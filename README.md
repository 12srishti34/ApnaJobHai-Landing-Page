# ApnaJobHai – Landing Page

## About the Project

ApnaJobHai is a job portal landing page developed using Laravel, PHP, MySQL, HTML, CSS and JavaScript.

This project focuses on creating a user-friendly landing page with different sections and interactive features to help visitors explore job-related resources, resume templates, blogs and career information.

It also includes features such as a chatbot, enquiry form, email integration and newsletter subscription with database storage.

## Features Implemented

- **Landing Page:** Created a homepage with multiple sections to introduce the platform and its services.
- **Navigation Bar:** Added navigation items with dropdown menus for different website sections although they are  not working as of now.
- **Image Carousel:** Added an automatic image carousel to display multiple images.
- **Hover Effects:** Implemented hover effects on cards and other website elements.
- **Icons:** Used Flaticons throughout the landing page to improve the user interface.
- **Resume Templates:** Added resume templates with real Canva links, organised according to different categories.
- **Chatbot:** Created a chatbot that interacts with visitors and collects information such as name, phone number, email, interests and preferred job role.
- **Chatbot Database Storage:** Chat conversations and submitted visitor details are stored in the database.
- **Email Integration:** Created a dedicated email address for receiving website enquiries and messages.
- **Enquiry Form:** Added an enquiry form where submitted information is stored in the database and sent through email.
- **Blogs Section:** Created a separate blogs page containing five blog cards. Each card opens a detailed blog for visitors to read.
- **Subscribe Now:** Added a newsletter subscription section that stores subscriber information in the database and sends the details through email.
- **Career Quick Reads:** Added a section for quick career-related reading links.
- **Sticky Bar:** Used CSS sticky positioning to keep selected website elements visible while scrolling.

## Technologies Used

- Laravel
- PHP
- MySQL
- HTML
- CSS
- JavaScript
- Bootstrap 


## Screenshots

### Homepage

![Homepage](Screenshots/homepage.png)

![Homepage Section 1](Screenshots/homepage1.png)

![Homepage Section 2](Screenshots/homepage2.png)

![Homepage Section 3](Screenshots/homepage3.png)

![Homepage Section 4](Screenshots/homepage4.png)

![Homepage Section 5](Screenshots/homepage5.png)

### Chatbot

![Chatbot](Screenshots/chatbot.png)

![Chatbot Conversation](Screenshots/chatbotconvo.png)

### Enquiry Form and Email Integration

![Career Enquiry and Email](Screenshots/careerinquiryandemail.png)

![Emails](Screenshots/emails.png)

![Email Saved in Database](Screenshots/emailsavedindb.png)

![Enquiry Saved in Database](Screenshots/inquirysavedindb.png)

### Resume Templates

![Resume Templates and Links](Screenshots/resumetemplateslink.png)

### Blogs and Quick Reads

![Blogs Page](Screenshots/blogspage.png)

![Blog Description](Screenshots/blogdescription.png)

![Subscribers Form and Quick Reads](Screenshots/subscribersformandquickread.png)

## Database Integration

The project uses MySQL to store information submitted through different features, including:

- Website enquiries
- Chatbot conversations and visitor details
- Newsletter subscription details
- Email-related enquiry information

## Project Scope

This is a landing page development project with selected interactive and database-connected features.

Some navigation links, cards and other sections are still under development and may not have complete functionality. The project is not a fully developed job portal.

The main focus was to practise Laravel, PHP, database operations, form handling, email integration, chatbot functionality and frontend development.

## Running the Project Locally

1. Install XAMPP and start Apache and MySQL.
2. Place the project folder inside the `htdocs` directory.
3. Install the required Composer dependencies.
4. Configure the database and mail settings in the `.env` file.
5. Create the required MySQL database and import the database tables.
6. Run the Laravel application using:

```bash
php artisan serve
```

7. Open the local development URL in your browser:

```text
http://127.0.0.1:8000
```

## Developed By

**Srishti Chadha**

GitHub: [12srishti34](https://github.com/12srishti34)