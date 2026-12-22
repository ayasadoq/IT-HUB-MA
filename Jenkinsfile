pipeline {
    agent any

    triggers {
        pollSCM('H/2 * * * *')
    }

    options {
        disableConcurrentBuilds()
    }

    stages {
        stage('Vérifier les fichiers') {
            steps {
                sh 'test -f Dockerfile'
                sh 'test -f k8s/app.yaml'
            }
        }

        stage('Analyse SonarQube') {
            steps {
                script {
                    def scanner = tool 'SonarScanner'

                    withSonarQubeEnv('SonarQube') {
                        sh """
                            "${scanner}/bin/sonar-scanner" \
                            -Dsonar.projectKey=it-hub-ma \
                            -Dsonar.projectName=IT-HUB-MA \
                            -Dsonar.sources=. \
                            -Dsonar.qualitygate.wait=true \
                            -Dsonar.exclusions=**/vendor/**,**/node_modules/**,**/.env*,**/.git/**
                        """
                    }
                }
            }
        }

        stage('Construire image Docker') {
            steps {
                sh 'docker build -t it-hub-ma:${BUILD_NUMBER} .'
            }
        }

        stage('Vérifier PHP') {
            steps {
                sh '''
                    docker run --rm it-hub-ma:${BUILD_NUMBER} sh -c \
                    "find /var/www/html -name '*.php' -print0 | xargs -0 -r -n1 php -l"
                '''
            }
        }
        stage('Analyse sécurité Trivy') {
            steps {
                sh '''
                    docker run --rm \
                    -v /var/run/docker.sock:/var/run/docker.sock \
                    -v trivy-cache:/root/.cache/trivy \
                    aquasec/trivy:latest image \
                    --image-src docker \
                    --severity HIGH,CRITICAL \
                    --exit-code 0 \
                    it-hub-ma:${BUILD_NUMBER}
                '''
            }
        }

        stage('Tests E2E Playwright') {
            steps {
                sh 'sh ci/run-e2e.sh'
            }
        }

        stage('Déployer Kubernetes') {
            steps {
                sh '''
                    kubectl --kubeconfig=/var/jenkins_home/kubeconfig-local \
                      set image deployment/web web=it-hub-ma:${BUILD_NUMBER} -n it-hub

                    kubectl --kubeconfig=/var/jenkins_home/kubeconfig-local patch deployment/web -n it-hub --type=strategic --patch-file=k8s/web-probes-patch.yaml
                    kubectl --kubeconfig=/var/jenkins_home/kubeconfig-local apply -f k8s/monitoring-rules.yaml
                    kubectl --kubeconfig=/var/jenkins_home/kubeconfig-local \
                      rollout status deployment/web -n it-hub --timeout=180s
                '''
            }
        }
    }
}
