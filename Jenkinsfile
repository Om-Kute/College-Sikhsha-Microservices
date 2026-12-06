
pipeline {
    agent any

    parameters {
        choice(
            name: 'ACTION',
            choices: ['BUILD', 'DESTROY'],
            description: 'Choose BUILD to deploy or DESTROY to stop the application'
        )
    }

    options {
        timestamps()
    }

    stages {

        stage('Checkout') {
            steps {
                echo 'Checking out source code'
                checkout scm
            }
        }

        stage('Validate') {
            steps {
                sh 'docker --version'
                sh 'docker compose version'
            }
        }

        stage('Build and Deploy') {
            when {
                expression { params.ACTION == 'BUILD' }
            }
            steps {
                withCredentials([
                    string(
                        credentialsId: 'college-db-password',
                        variable: 'DB_PASSWORD'
                    )
                ]) {
                    sh '''
                        set +x
                        printf 'DB_PASSWORD=%s\\n' "$DB_PASSWORD" > .env
                        chmod 600 .env

                        docker compose config -q
                        docker compose up -d --build
                    '''
                }
            }
        }

        stage('Destroy Application') {
            when {
                expression { params.ACTION == 'DESTROY' }
            }
            steps {
                withCredentials([
                    string(
                        credentialsId: 'college-db-password',
                        variable: 'DB_PASSWORD'
                    )
                ]) {
                    sh '''
                        set +x
                        printf 'DB_PASSWORD=%s\\n' "$DB_PASSWORD" > .env
                        chmod 600 .env

                        docker compose down
                    '''
                }
            }
        }

        stage('Verify') {
            steps {
                sh 'docker compose ps'
            }
        }
    }

    post {
        success {
            echo "Pipeline completed successfully: ${params.ACTION}"
        }

        failure {
            echo 'Pipeline failed. Check Console Output.'
        }
    }
}
