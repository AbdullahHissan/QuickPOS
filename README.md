# QuickPOS Website

## Project Description
QuickPOS is a responsive website designed to present a point-of-sale system. It includes information about features, benefits, pricing, and a contact form.

## Technologies Used
- HTML
- CSS
- PHP

## Features
- Responsive website design
- Navigation menu
- Hero section and dashboard preview
- Features and benefits sections
- Pricing section
- Product search by name
- Product details dialog with category, description, price, and availability
- Contact form with Name, Email, and Message fields
- PHP server-side form validation
- Email format validation
- Error messages for invalid input
- Success message for valid submission

## Project Files
- `index.php` — Website structure and PHP contact form validation
- `style.css` — Website styling and responsive layout
- `README.md` — Project documentation

## How to Run the Project
1. Install PHP on your computer.
2. Open the project folder in VS Code.
3. Open the integrated terminal.
4. Navigate to the project directory:

   `cd C:\QuickPOS`

5. Start the PHP development server:

   `php -S localhost:8000`

6. Open this address in your browser:

   `http://localhost:8000`

Keep the terminal running while using the website.

## Product Details Testing

1. Open the Products section and select **View Details** on a product.
2. Verify the dialog shows the selected product's category, description, price, and availability.
3. Close the dialog with its close button, by selecting outside it, or by pressing Escape.
4. Search for a product and confirm its details button still opens the matching product.

## Contact Form Testing

### Test 1: Empty Fields
Submit the form without entering the required information. The form should display validation messages.

### Test 2: Invalid Email
Enter an invalid email address, such as `ali123`. The form should display an email validation error.

### Test 3: Valid Submission
Enter a name, a valid email address, and a message. The form should display a success message.

## Limitations
The contact form simulates a successful submission. It does not store form data in a database or send emails.

## Developer
QuickPOS Project — PHP Contact Form and Responsive Website


## Project Setup

QuickPOS is a Point of Sale system developed as a semester project.

### Version Control

This project uses Git and GitHub for version control and Jira for task tracking.

### Running the Project

Run the project using the local PHP server:

```bash
php -S localhost:8000