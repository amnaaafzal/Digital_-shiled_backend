DIGITAL SHIELD - PHP BACKEND

Local Docker test (run these commands inside this backend folder):

  docker build -t digital-shield-backend .
  docker run -d --name digital-shield-backend -p 8080:80 -v digital-shield-data:/var/www/html/data digital-shield-backend

Test backend:
  http://localhost:8080/

Health response:
  {"status":"ok","project":"Digital Shield","message":"PHP backend is running."}

Contact form endpoint:
  http://localhost:8080/submit_contact.php

The contact form in ../contact.html has a placeholder action:
  http://YOUR_EC2_PUBLIC_IP:8080/submit_contact.php

After the AWS EC2 deployment, replace YOUR_EC2_PUBLIC_IP with the actual
EC2 public IPv4 address. Keep the :8080 port if the container is published
using -p 8080:80 and the EC2 security group allows TCP 8080.

Database:
  SQLite database is created automatically at data/digital_shield.sqlite.
  The Docker named volume keeps submissions when the container is replaced.

IMPORTANT:
- Do not commit real visitor information or the SQLite database to a public repository.
- This starter backend stores contact/review submissions; it does not send email.
- For a public production website, add HTTPS, spam protection, rate limiting,
  and a privacy notice before collecting real personal information.
