pipeline {
    agent any

    stages {
        stage('Vérifier les fichiers') {
            steps {
                sh 'test -f Dockerfile'
                sh 'test -f k8s/app.yaml'
            }
        }

        stage('Construire image Docker') {
            steps {
                sh 'docker build -t it-hub-ma:${BUILD_NUMBER} .'
            }
        }

        stage('Vérifier le code PHP') {
            steps {
                sh '''
                    docker run --rm it-hub-ma:${BUILD_NUMBER} sh -c \
                    "find /var/www/html -name '*.php' -print0 | xargs -0 -r -n1 php -l"
                '''
            }
        }

        stage('Déployer sur Kubernetes') {
            steps {
                sh '''
                    kubectl --kubeconfig=/var/jenkins_home/kubeconfig-local \
                      set image deployment/web web=it-hub-ma:${BUILD_NUMBER} -n it-hub

                    kubectl --kubeconfig=/var/jenkins_home/kubeconfig-local \
                      rollout status deployment/web -n it-hub --timeout=180s
                '''
            }
        }
    }
}