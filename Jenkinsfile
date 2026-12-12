pipeline {
    agent any

    stages {
        stage('Vérifier les fichiers Docker') {
            steps {
                sh 'test -f Dockerfile'
                sh 'test -f docker-compose.yml'
                echo 'Les fichiers Docker sont présents.'
            }
        }

        stage('Construire image Docker') {
            steps {
                sh 'docker version'
                sh 'docker build -t it-hub-ma:${BUILD_NUMBER} .'
            }
        }
    }
}