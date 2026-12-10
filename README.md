# 🥜 TechTrivia

### An Interactive Programming and Technology Quiz Game

**TechTrivia** is a web-based educational quiz game designed to help students develop and strengthen their knowledge of programming, web development, algorithms, and networking through interactive gameplay.

The project combines educational assessment with game-inspired mechanics, including difficulty levels, experience points (XP), achievements, player progression, leaderboards, and AI-assisted question generation.

Rather than presenting programming questions through traditional quizzes alone, TechTrivia aims to make technical learning more engaging, interactive, and rewarding.

---

## 📌 Table of Contents

1. [Project Overview](#-project-overview)
2. [Project Objectives](#-project-objectives)
3. [Features](#-features)
4. [AI Question Generation](#-ai-question-generation)
5. [Technology Stack](#-technology-stack)
6. [System Architecture](#-system-architecture)
7. [Project Structure](#-project-structure)
8. [System Requirements](#-system-requirements)
9. [Installation and Setup](#-installation-and-setup)
10. [Database Configuration](#-database-configuration)
11. [Gemini API Configuration](#-gemini-api-configuration)
12. [Running the Application](#-running-the-application)
13. [Database Backup and Recovery](#-database-backup-and-recovery)
14. [Security Considerations](#-security-considerations)
15. [Development Guidelines](#-development-guidelines)
16. [Troubleshooting](#-troubleshooting)
17. [Future Improvements](#-future-improvements)
18. [Development Team](#-development-team)
19. [License](#-license)

---

## 📖 Project Overview

TechTrivia is an interactive quiz application focused on information technology and programming-related subjects.

It provides students with an environment where they can answer technical questions, track their performance, earn experience points, unlock achievements, and compete through a leaderboard.

The system also incorporates Google Gemini AI to assist administrators in generating technology-related quiz questions. Generated questions undergo an approval process before becoming available for gameplay.

**Project Type:** Web-Based Quiz Game  
**Primary Audience:** Information Technology Students and Programming Learners  
**Platform:** Web Browser  
**Repository:** https://github.com/PeanutRolls07/TechTrivia

## 🎯 Project Objectives

The primary objectives of TechTrivia are:

- Provide an interactive learning environment for programming and technology subjects.
- Improve students' familiarity with programming concepts and technical terminology.
- Encourage continuous learning through player progression and achievements.
- Provide performance tracking through XP, statistics, and leaderboards.
- Reduce manual question preparation through AI-assisted question generation.
- Maintain question quality through administrative review and approval.
- Provide administrators with tools for managing quiz content and player accounts.

---

## 🎮 Features

### 1. Player Account Management

- Player registration and login.
- Account authentication and session management.
- Player settings and account management.
- Forgot-password functionality.
- Account deletion and recovery workflows.

### 2. Interactive Quiz System

- Multiple-choice questions.
- Identification-type questions.
- Different difficulty levels:
  - Easy
  - Medium
  - Hard
- Quiz sessions and result tracking.
- Gameplay feedback and result screens.
- Question timers and difficulty-based gameplay settings.

### 3. Player Progression System

- Experience Points (XP).
- Player levels.
- Achievement unlocking.
- Quiz performance tracking.
- Streak-related progression.
- Leaderboard rankings.

### 4. Achievement System

TechTrivia provides achievements to recognize player accomplishments.

Achievement categories include:

- Quiz completion.
- Streak progression.
- XP milestones.

Achievements can be organized into unlocked and locked states to help players track their progress.

### 5. Leaderboard

The leaderboard provides a competitive overview of player performance.

It encourages players to improve their quiz results and continue progressing through the system.

### 6. Administrative Management

The administrative interface provides tools for managing important system operations.

Administrative capabilities include:

- Player management.
- Question management.
- AI-generated question review.
- Approval and rejection of pending questions.
- Administrative settings.
- Notifications and account-related requests.

### 7. Notification and Account Recovery Management

The system includes notification and soft-delete functionality to support account-related administrative workflows.

This includes maintaining records of relevant account deletion and recovery requests.

---

## 🤖 AI Question Generation

One of TechTrivia's major features is its integration with the **Google Gemini API**.

The AI-assisted question generation system helps administrators prepare technology-related quiz questions without manually writing every question.

### Supported Categories

- Algorithms
- JavaScript
- Networking
- Web Development

### Supported Difficulty Levels

- Easy
- Medium
- Hard

### Question Generation Workflow

1. The administrator opens the AI question generator.
2. A category and difficulty level are selected.
3. The administrator specifies the desired number of questions.
4. The application communicates with the Gemini API.
5. Generated questions are processed by the application.
6. Generated questions are submitted for administrative review.
7. The administrator approves or rejects the questions.
8. Approved questions become available for gameplay.

**Important:** AI-generated questions are not automatically trusted. Administrative review is part of the content-quality process.

### Generation Configuration

The AI generation process supports configurable batch sizes and generation limits.

| Environment Variable | Default |
|---|---:|
| `GEMINI_MODEL` | `gemini-3.5-flash-lite` |
| `AI_BATCH_SIZE` | `5` |
| `AI_MAX_QUESTIONS_PER_RUN` | `50` |

The generation system requires an active internet connection and a valid Gemini API key.

---

## 🛠 Technology Stack

| Technology | Purpose |
|---|---|
| PHP | Server-side application logic |
| MySQL | Relational database management |
| HTML5 | Web page structure |
| CSS3 | Interface styling |
| JavaScript | Client-side interactions |
| Google Gemini API | AI-assisted question generation |
| Git | Version control |
| GitHub | Source code hosting |

### Development Tools

- Visual Studio Code
- MySQL Server
- MySQL Workbench
- PHP CLI / Built-in Development Server
- Git
- Modern Web Browser

---

## 🏗 System Architecture

TechTrivia follows a modular PHP application structure that separates responsibilities across controllers, models, core components, helpers, configuration, and views.

### Main Architectural Components

**1. Controllers**

Handle incoming application requests and coordinate system operations.

Examples:
- `AuthController.php`
- `QuizController.php`
- `SettingsController.php`
- `AiQuestionController.php`

**2. Models**

Represent application data and database-related operations.

Examples:
- `User.php`
- `Question.php`
- `GameSession.php`
- `AiQuestion.php`

**3. Core**

Contains shared application services and infrastructure.

Examples:
- Database connection management.
- Gemini API communication.
- Notification storage.
- Soft-delete storage.

**4. Views**

Contain the user-facing pages and administrative interfaces.

**5. Helpers**

Provide reusable functions for common operations, including session handling and CSRF protection.

### Application Request Flow

A simplified application flow:

`User Interaction → PHP Application → Controller → Model / Core → MySQL Database → Response`

For AI-assisted question generation:

`Administrator → AI Generator → AiQuestionController → GeminiClient → Gemini API → Question Processing → Pending Review → Administrative Approval`

---

## 📂 Project Structure

```text
TechTrivia/
│
├── assets/
│   ├── audio/
│   │   └── question-bgm/
│   ├── css/
│   ├── image/
│   └── js/
│
├── config/
│   ├── ai.php
│   └── database.php
│
├── controllers/
│   ├── AiQuestionController.php
│   ├── AuthController.php
│   ├── QuizController.php
│   └── SettingsController.php
│
├── core/
│   ├── Database.php
│   ├── GeminiClient.php
│   ├── NotificationStore.php
│   └── SoftDeleteStore.php
│
├── helpers/
│   ├── csrf_helper.php
│   └── session_helper.php
│
├── models/
│   ├── AiQuestion.php
│   ├── GameSession.php
│   ├── Model.php
│   ├── Question.php
│   └── User.php
│
├── public/
│   └── logout.php
│
├── scripts/
│   └── ai_generate_cron.php
│
├── views/
│   ├── achievements.php
│   ├── admin.php
│   ├── admin_settings.php
│   ├── ai_generator.php
│   ├── dashboard.php
│   ├── deleted.php
│   ├── forgot_password.php
│   ├── game_over.php
│   ├── leaderboard.php
│   ├── notifications.php
│   ├── quiz.php
│   ├── register.php
│   ├── results.php
│   ├── select_quiz.php
│   └── settings.php
│
├── autoload.php
├── config/database.php
├── db.sql
├── db_migration.sql
├── db_migration_ai_questions.sql
├── index.php
├── login.php
├── .gitignore
└── README.md
```

*The directory tree describes the main application components. Additional files may be introduced as development continues.*

---

## 💻 System Requirements

Before installing TechTrivia, prepare the following:

- Windows, Linux, or macOS.
- PHP with PDO MySQL support.
- PHP cURL extension for Gemini API communication.
- MySQL Server.
- MySQL Workbench (recommended for database administration).
- Git.
- Visual Studio Code or another code editor.
- Modern web browser.
- Internet connection for AI question generation.

PHP and MySQL versions should be compatible with the syntax and features used by the project.

---

## ⚙ Installation and Setup

### Step 1: Clone the Repository

Open PowerShell or a terminal.

```bash
git clone https://github.com/PeanutRolls07/TechTrivia.git
```

Navigate into the project directory:

```bash
cd TechTrivia
```

### Step 2: Open the Project

Open the project in Visual Studio Code:

```bash
code .
```

Alternatively, open the folder manually through Visual Studio Code.

### Step 3: Configure MySQL

Start MySQL Server and open MySQL Workbench.

Create the project database:

```sql
CREATE DATABASE quiz_game;
```

Select the `quiz_game` database and import the base SQL file:

```text
db.sql
```

The repository also contains migration files:

```text
db_migration.sql
db_migration_ai_questions.sql
```

Review the migration contents and the current database schema before applying them. Apply only migrations that are required and have not already been applied.

**Important:** Do not repeatedly execute migrations on an existing database without checking their effects.

### Step 4: Configure Database Credentials

Open:

```text
config/database.php
```

The project reads database settings from environment variables.

The default configuration is:

```php
<?php

define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_NAME', getenv('DB_NAME') ?: 'quiz_game');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
```

Set the appropriate environment variables for your MySQL installation.

For example, in a PowerShell session:

```powershell
$env:DB_HOST = "localhost"
$env:DB_NAME = "quiz_game"
$env:DB_USER = "root"
$env:DB_PASS = "YOUR_LOCAL_MYSQL_PASSWORD"
```

Replace the placeholder with your own local MySQL password.

Do not commit actual database passwords to GitHub.

---

## 🔑 Gemini API Configuration

To enable AI-assisted question generation, configure a valid Google Gemini API key.

### Step 1: Obtain an API Key

Visit Google AI Studio:

https://aistudio.google.com/

Create or obtain an API key according to Google's current requirements.

### Step 2: Configure the Environment Variable

In PowerShell:

```powershell
$env:GEMINI_API_KEY = "YOUR_GEMINI_API_KEY"
```

Optionally configure the model:

```powershell
$env:GEMINI_MODEL = "gemini-3.5-flash-lite"
```

Additional generation settings can be configured:

```powershell
$env:AI_BATCH_SIZE = "5"
$env:AI_MAX_QUESTIONS_PER_RUN = "50"
```

### Important Security Notes

- Never hardcode your Gemini API key into PHP source files.
- Never upload API keys to GitHub.
- Do not share your API key publicly.
- Keep API credentials in environment variables or an appropriately secured environment configuration.
- AI generation requires internet connectivity.
- API availability, quotas, and pricing are controlled by Google and may change.

---

## ▶ Running the Application

After configuring PHP and MySQL, open PowerShell in the project root.

Start the PHP development server:

```powershell
php -S localhost:8000 -t .
```

Open your browser:

http://localhost:8000

The PHP built-in server is intended for local development and testing, not production hosting.

### Checking PHP Configuration

To check your PHP version:

```powershell
php -v
```

To check available PHP extensions:

```powershell
php -m
```

Confirm that the required PDO MySQL and cURL extensions are enabled.

---

## 💾 Database Backup and Recovery

Database backup and recovery are important for protecting application data.

TechTrivia includes SQL database files and application components related to notification and soft-delete storage.

### Backup Recommendations

- Maintain regular database backups.
- Store backups outside the publicly accessible application directory.
- Keep backup copies in a secure location.
- Test restoration procedures periodically.
- Never upload real player records or private backups to a public repository.

### Recovery Considerations

Before restoring a database:

1. Create a backup of the current database.
2. Verify the backup file.
3. Confirm the target database.
4. Restore the database.
5. Verify the application's data and functionality.

---

## 🔐 Security Considerations

Security should remain a priority throughout the development and deployment of TechTrivia.

Current architectural security-related components include:

- Session management.
- CSRF helper functionality.
- Environment-based database configuration.
- Environment-based Gemini API configuration.
- Soft-delete and notification storage separation.

### Development and Deployment Recommendations

- Use HTTPS when deploying publicly.
- Never expose database credentials.
- Never publish API keys.
- Validate and sanitize user input.
- Use secure password hashing.
- Apply appropriate authorization checks to administrative operations.
- Restrict access to sensitive administrative functionality.
- Avoid exposing database backups, logs, and private user records.
- Keep PHP, MySQL, and dependencies updated.

Security-related components should be reviewed and tested as the application evolves. Their presence alone does not guarantee that every application endpoint is secure.

---

## 🧑‍💻 Development Guidelines

To maintain project consistency, future modifications should follow these guidelines.

### 1. Preserve Existing Architecture

Use the existing controllers, models, core components, helpers, and views when adding functionality.

Avoid unnecessary duplication of existing functionality.

### 2. Keep Changes Focused

When modifying the application:

- Identify the relevant files first.
- Make changes related to the requested feature.
- Avoid unrelated modifications.
- Preserve existing working functionality.
- Test affected application flows.

### 3. Maintain Database Consistency

When modifying database structures:

- Update the appropriate SQL migration.
- Keep model operations consistent with the schema.
- Test database changes before deployment.
- Maintain backup copies before destructive changes.

### 4. Maintain API Security

AI integration should continue using environment-based credentials.

Generated content should pass through the existing review and approval workflow.

### 5. Test Before Publishing

Before pushing changes to GitHub:

- Check PHP syntax.
- Test affected pages.
- Verify database connectivity.
- Test relevant user workflows.
- Review the Git changes.
- Confirm that no secrets or private records are included.

---

## 🛠 Troubleshooting

### Database Connection Error

Possible causes:

- MySQL Server is not running.
- Incorrect database name.
- Incorrect database username or password.
- PDO MySQL extension is unavailable.

Check the database configuration and verify that MySQL is running.

### Gemini API Error

Possible causes:

- Missing or invalid API key.
- Internet connection problems.
- API quota limitations.
- Unsupported or unavailable model.
- Incorrect API configuration.

Verify the environment variables and check Google's current API documentation.

### PHP Command Not Recognized

If PowerShell cannot recognize `php`, PHP may not be included in the system PATH.

Verify the PHP installation and configure the PATH environment variable.

### Page Not Found

Check that:

- The PHP development server is running.
- You are accessing the correct local URL.
- The application files are in the expected directory.
- The requested PHP page exists.

### Changes Are Not Appearing

Try:

- Refreshing the browser.
- Clearing the browser cache.
- Checking the PHP server output.
- Reviewing browser developer tools for JavaScript and CSS errors.

---

## 🚀 Future Improvements

TechTrivia can continue evolving through future development.

Potential improvements include:

- Expanded programming and networking question categories.
- Additional question formats.
- Improved quiz analytics and performance dashboards.
- Enhanced administrative monitoring.
- More achievement categories.
- Additional player progression mechanics.
- Improved question validation.
- More detailed reporting.
- Expanded accessibility and responsive design.
- Automated testing.
- Improved deployment and configuration management.

These are potential development directions, not necessarily features already implemented.

---

## 👥 Development Team

TechTrivia was developed collaboratively.

|--------------------|-------------------------------|
|     Contributor    | Responsibility                |
|--------------------|-------------------------------|
| Arvin E. Endico    | Game Development              |
| Kent Lester Zabala | Backend / API                 |
| Diana Mae Canoy    | Database Management / Testing |
|--------------------|-------------------------------|

*Contributor roles describe the team's project responsibilities.*

---

## 📜 License

No formal open-source license has been specified yet.

Unless a license is added, the repository should be treated as having no explicit open-source reuse permission. Please contact the project owner before redistributing or reusing the project.

---

## ⭐ Acknowledgment

TechTrivia represents an effort to combine programming education, interactive gameplay, database management, and AI-assisted content generation into one learning platform.

The goal is simple:

**Make learning technology more interactive, engaging, and rewarding.**

---

**TechTrivia — Learn. Play. Progress.** 🥜🎮
