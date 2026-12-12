pipeline {
    agent any

    stages {
        stage('Vérifier les fichiers Docker') {
            steps {
                sh 'test -f Dockerfile'
                sh 'test -f docker-compose.yml'
                echo 'Les fichiers Docker du projet sont présents.'
            }
        }
    }
}
