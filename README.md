# Registration Form

A student registration assignment using HTML, CSS, JavaScript, jQuery and PHP.

## Run locally

Install PHP 8 or later. Open a terminal in this folder and run

```powershell
php -S localhost:8000
```

Open http://localhost:8000 in your browser. Complete the form and select Submit registration. The confirmation displays the submitted details. Clear form resets the inputs.

## Cloud deployment with Render

1. Put this project in a GitHub repository.
2. In Render, choose New, then Web Service, and connect the repository.
3. Select Docker as the language. The included Dockerfile configures Apache and PHP to listen on port 10000.
4. Choose a suitable compute plan and deploy. Open the public URL shown in the dashboard.

See https://render.com/docs/docker and https://render.com/docs/web-services for platform instructions.

## How it works

- index.php renders the form, validates submitted data, and displays an escaped confirmation.
- assets/style.css styles the form and confirmation for desktop and mobile.
- assets/app.js uses jQuery for form feedback and reset behavior.
- assets/jquery.min.js contains the local jQuery library.

This demonstration displays submitted information for the current request. It does not store registrations in a database.

## Deploy on Vercel

Import the GitHub repository into Vercel as a new project. Use the repository root and select Other as the framework preset. The included vercel.json configures the community PHP runtime and the homepage route. Leave build and output settings at their defaults, then deploy.

The PHP runtime is community-maintained. Form submissions display a confirmation and are not stored permanently.

## Registered students

Use the sidebar's Registered students button to open the searchable directory. Successful submissions save the student's name, course, education level, study mode and preferred session in the current browser's local storage. Contact details and street addresses are not saved to the directory.

The directory is device- and browser-specific. Clearing browser data removes it. A shared directory across devices would require a database and authenticated access.
