# Student Registration Form

Programming Assignment 2 - a web application with HTML, CSS, JavaScript, jQuery and PHP for an online student registration form. When the form is submitted, PHP shows the entered details on the browser in a formatted table.

Live website: https://student-registration-form-3h43.onrender.com/

GitHub: https://github.com/sharanagoudabiradar/student-registration-form

(Free hosting: the first visit after some time may take about 50 seconds to load.)

## Features

- Registration form with text, email, phone, date, radio buttons, dropdowns, checkboxes and textarea
- Form validation with jQuery before submitting
- PHP checks the data again on the server (`submit.php`)
- On success, the details are shown in styled tables with a registration number and age
- If something is wrong, PHP shows the list of errors
- Print button and responsive design for mobile

## Technologies Used

- HTML5
- CSS3
- JavaScript and jQuery
- PHP 8
- Git, GitHub and Render (cloud hosting)

## Project Structure

```text
registration-form/
├── index.html      (the form)
├── submit.php      (PHP - checks and shows the data)
├── css/
│   └── style.css
├── js/
│   ├── jquery.js
│   └── script.js   (jQuery validation)
├── Dockerfile      (for hosting on Render)
└── README.md
```

## How to Run on Your Computer

PHP must be installed. Open the project folder in VS Code, open the terminal and run:

```
php -S localhost:8000
```

Then open http://localhost:8000 in the browser.

(Live Server alone will not run PHP files.)

## Deployment

The project is pushed to GitHub and hosted on **Render**:

1. Sign in to https://render.com with GitHub.
2. New > Web Service > select this repository.
3. Language: Docker, Instance type: Free, then Deploy.
