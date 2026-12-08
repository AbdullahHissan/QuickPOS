<?php

function validateContactForm($name, $email, $message)
{
    $errors = [];

    $name = trim($name);
    $email = trim($email);
    $message = trim($message);

    if ($name === "") {
        $errors["name"] = "Please enter your name.";
    }

    if ($email === "") {
        $errors["email"] = "Please enter your email.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Please enter a valid email address.";
    }

    if ($message === "") {
        $errors["message"] = "Please enter a message.";
    }

    return $errors;
}