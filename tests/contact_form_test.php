<?php
require_once __DIR__ . "/../contact_validation.php";

$passed = 0;

function checkTest($description, $condition)
{
    global $passed;

    if (!$condition) {
        fwrite(STDERR, "FAIL: " . $description . PHP_EOL);
        exit(1);
    }

    echo "PASS: " . $description . PHP_EOL;
    $passed++;
}

// Test 1: Empty name is rejected.
$errors = validateContactForm("", "user@example.com", "Hello");
checkTest("Empty name is rejected", isset($errors["name"]));

// Test 2: Invalid email is rejected.
$errors = validateContactForm("Abdullah", "invalid-email", "Hello");
checkTest("Invalid email is rejected", isset($errors["email"]));

// Test 3: Empty message is rejected.
$errors = validateContactForm("Abdullah", "abdullah@example.com", "");
checkTest("Empty message is rejected", isset($errors["message"]));

// Test 4: Valid input is accepted.
$errors = validateContactForm(
    "Abdullah",
    "abdullah@example.com",
    "I would like more information."
);
checkTest("Valid input is accepted", empty($errors));

echo PHP_EOL . "$passed tests passed." . PHP_EOL;