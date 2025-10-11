from playwright.sync_api import sync_playwright, expect

def run(playwright):
    browser = playwright.chromium.launch()
    page = browser.new_page()

    # Navigate to the admin login page
    page.goto("http://localhost:8000/admin/index.php")
    page.screenshot(path="jules-scratch/verification/admin_login_page_before_fill.png")

    # Fill in the login form
    page.fill("input[name='username']", "admin")
    page.fill("input[name='password']", "password")
    page.click("input[type='submit']")

    # Wait for navigation and take a screenshot of the dashboard
    page.wait_for_load_state()
    page.screenshot(path="jules-scratch/verification/admin_dashboard_page.png")

    # Navigate to the add car page
    page.click("a[href='add_car.php']")
    page.wait_for_load_state()
    page.screenshot(path="jules-scratch/verification/add_car_page.png")

    browser.close()

with sync_playwright() as playwright:
    run(playwright)