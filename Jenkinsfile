pipeline {
  agent any
  stages {
    stage('Unit tests') {
      steps {
        sh '''
          export APP_KEY=base64:$(openssl rand -base64 32)
          export APP_URL=http://localhost DB_PASSWORD=ci-only
          docker compose --profile test run --rm --build test
        '''
      }
    }
    stage('Deploy to prod') {
      steps {
        sshagent(['vm-ssh']) {
          sh '''
            ssh -o StrictHostKeyChecking=accept-new jhon@192.168.56.10 "
              cd /opt/blog &&
              git pull origin main &&
              docker compose up -d --build &&
              docker compose exec -T app php artisan optimize
            "
          '''
        }
      }
    }
    stage('Smoke test') {
      steps {
        retry(5) {
          sh 'sleep 5 && curl -fsS -o /dev/null http://192.168.56.10/'
        }
      }
    }
  }
}