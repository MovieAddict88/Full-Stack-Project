from playwright.sync_api import sync_playwright, expect

def run(playwright):
    browser = playwright.chromium.launch()
    page = browser.new_page()

    # Navigate to the car listing page
    page.goto("http://localhost:8000/cars.php")
    page.screenshot(path="jules-scratch/verification/cars_page.png")

    # Since there are no cars in the database, we will just check the page title
    expect(page).to_have_title("Car Rental Management System")

    browser.close()

with sync_playwright() as playwright:
    run(playwright)