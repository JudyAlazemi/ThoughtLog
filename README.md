# ThoughtLog Web App 

## Group 2
    Group name: ThoughtLog

    Group members: 
        HASSAN MOHAMMED     230075823
        JUDY ALAZEMI        240006112 

## Table of contents
1. Project Overview
2. Prerequisites
3. How to Run
4. Default Login
5. Project Structure
6. Shared files
7. Hassan Mohammed's pages
8. Judy Alazemi's pages

...

## Project Overview
ThoughtLog is web app developed as part of the CS3SP group project.

## Prerequisites
- Docker Desktop installed and running

## How to Run
1. Clone/download this repository.
2. From the project root (where `docker-compose.yml` is), run: 'docker compose up -d --build'

3. Open the app at: http://localhost:8080/index.php
4. Open phpMyAdmin at: http://localhost:8081
   - Username: `student`
   - Password: `student`
5. If the `entries` table doesn't exist yet, open phpMyAdmin, select `app_db`, go to the SQL tab, paste in `setup.sql`, and click Go.

## Default Login
A seeded test user is available:
- Username: `John`
- Password: `bishnu`

## Project Structure
- `src/` — the application's PHP, CSS and JS files
- `web/` — Dockerfile and php.ini for the PHP/Apache container
- `docker-compose.yml` — defines the web, database and phpMyAdmin containers
- `setup.sql` — creates the `users` and `entries` tables
- `.env` — database name/credentials used by docker-compose

## Shared files
`style.css` and `setup.sql` were developed collaboratively by both group members.

## Hassan Mohammed's pages:
- confirm-password.php
- db.php
- forgot-password.php
- index.php
- login.php
- logout.php
- register.php
- reset-password.php
- results.php
- verify-email.php

- Dockerfile
- php.ini
- .env
- docker-compose.yml

## Judy Alazemi's pages:
- dashboard.php
- entries.php
- profile.php
- nav.php

- designed images using Adobe Express
- designed web app style using Figma

- nav.js
- script.js
- nav.js
- script.js
- style.css

- setup.sql

'attack-poc/csrf.html' is not part of ThoughtLog:

     it simulates a malicious third-party page used to demonstrate the CSRF vulnerability in profile_email_vuln.php. 
     
    It must be opened directly from disk (file://), not served by the app.