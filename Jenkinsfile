pipeline {
    agent any

    triggers {
        pollSCM('H/2 * * * *')
    }

    parameters {
        booleanParam(name: 'ENABLE_STAGING', defaultValue: false, description: 'Déployer et valider staging avant le cluster local (namespace it-hub-staging à préparer)')
        booleanParam(name: 'DEPLOY_LOCAL', defaultValue: true, description: 'Déployer sur Kubernetes Docker Desktop')
        booleanParam(name: 'DEPLOY_EKS', defaultValue: false, description: 'Publier dans Amazon ECR et déployer sur Amazon EKS (cluster facturé)')
        booleanParam(name: 'RUN_RESILIENCE_TESTS', defaultValue: false, description: 'Supprimer un pod web puis le pod MySQL après le déploiement et vérifier la reprise')
    }

    environment {
        REPORTS_DIR = 'reports'
        TRIVY_IMAGE = 'aquasec/trivy:0.69.3'
        AWS_CLI_IMAGE = 'amazon/aws-cli:2.31.0'
        AWS_REGION = 'eu-north-1'
        ECR_REPOSITORY = 'it-hub-ma-dev'
        EKS_CLUSTER = 'it-hub-ma-dev'
    }

    options {
        disableConcurrentBuilds()
        buildDiscarder(logRotator(numToKeepStr: '15', artifactNumToKeepStr: '5'))
        timeout(time: 90, unit: 'MINUTES')
    }

    stages {
        stage('Préparer') {
            steps {
                sh 'rm -rf "$REPORTS_DIR" && mkdir -p "$REPORTS_DIR"'
                script {
                    env.GIT_SHORT = sh(script: 'git rev-parse --short=7 HEAD', returnStdout: true).trim()
                    env.IMAGE_TAG = "${env.BUILD_NUMBER}-${env.GIT_SHORT}"
                    currentBuild.displayName = "#${env.IMAGE_TAG}"
                }
                sh 'docker version --format "Docker {{.Server.Version}}" && kubectl version --client'
            }
        }

        stage('Contrôles statiques') {
            parallel {
                stage('Scripts et manifestes') {
                    steps {
                        sh 'sh ci/check-files.sh'
                    }
                }
                stage('Secrets et configuration') {
                    steps {
                        sh 'sh ci/scan-source.sh'
                    }
                }
            }
        }

        stage('Analyse SonarQube') {
            steps {
                script {
                    def scanner = tool 'SonarScanner'

                    withSonarQubeEnv('SonarQube') {
                        sh "\"${scanner}/bin/sonar-scanner\" -Dsonar.projectVersion=${env.IMAGE_TAG}"
                    }
                }
            }
        }

        stage('Construire image Docker') {
            steps {
                sh '''
                    docker build --pull \
                      --build-arg SECURITY_UPDATES="$(date -u +%Y-%m-%d)" \
                      --label org.opencontainers.image.revision="$(git rev-parse HEAD)" \
                      --label org.opencontainers.image.version="$IMAGE_TAG" \
                      -t "it-hub-ma:$IMAGE_TAG" .
                '''
            }
        }

        stage('Vérifier PHP') {
            steps {
                sh '''
                    docker run --rm "it-hub-ma:$IMAGE_TAG" sh -c \
                    "apache2ctl configtest && find /var/www/html -name '*.php' -print0 | xargs -0 -r -n1 php -l"
                '''
            }
        }

        stage('Analyse sécurité Trivy') {
            steps {
                sh 'sh ci/scan-image.sh'
            }
        }

        stage('Tests E2E Playwright') {
            steps {
                sh 'sh ci/run-e2e.sh'
            }
        }

        stage('Staging') {
            when { expression { params.ENABLE_STAGING } }
            steps {
                sh 'OVERLAY=staging sh ci/deploy-kubernetes.sh'
                sh 'sh ci/test-pod-recovery.sh it-hub-staging'
            }
        }

        stage('Déployer Kubernetes local') {
            when { expression { params.DEPLOY_LOCAL } }
            steps {
                sh 'OVERLAY=local sh ci/deploy-kubernetes.sh'
            }
        }

        stage('Tester la reprise locale') {
            when { expression { params.DEPLOY_LOCAL && params.RUN_RESILIENCE_TESTS } }
            steps {
                sh 'sh ci/test-pod-recovery.sh it-hub'
                sh 'sh ci/test-mysql-persistence.sh it-hub'
            }
        }

        stage('Livrer sur AWS') {
            when { expression { params.DEPLOY_EKS } }
            environment {
                // Clé d'accès de l'utilisateur IAM it-hub-ma-dev-jenkins, enregistrée dans Jenkins.
                AWS_CREDENTIALS = credentials('aws-it-hub')
                // ci/lib/aws.sh lit AWS_CREDENTIALS_USR et AWS_CREDENTIALS_PSW.
            }
            stages {
                stage('Publier dans ECR') {
                    steps {
                        sh 'sh ci/publish-ecr.sh'
                    }
                }
                stage('Déployer sur EKS') {
                    steps {
                        sh 'OVERLAY=eks sh ci/with-eks.sh sh ci/deploy-kubernetes.sh'
                    }
                }
                stage('Tester la reprise sur EKS') {
                    when { expression { params.RUN_RESILIENCE_TESTS } }
                    steps {
                        sh 'sh ci/with-eks.sh sh ci/test-pod-recovery.sh it-hub-eks'
                        sh 'sh ci/with-eks.sh sh ci/test-mysql-persistence.sh it-hub-eks'
                    }
                }
            }
        }
    }

    post {
        always {
            archiveArtifacts artifacts: 'reports/**', allowEmptyArchive: true, fingerprint: true
            sh 'sh ci/clean-images.sh || true'
        }
        success {
            echo "Version ${env.IMAGE_TAG} validée."
        }
        failure {
            echo 'Échec : consulter la première étape en rouge et les rapports archivés.'
        }
    }
}
