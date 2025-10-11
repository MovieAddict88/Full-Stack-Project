from playwright.sync_api import sync_playwright

def run(playwright):
    browser = playwright.chromium.launch()
    page = browser.new_page()
    page.goto("http://localhost:8000/documents.php")
    page.screenshot(path="jules-scratch/verification_v2/documents.png")
    browser.close()

with sync_playwright() as playwright:
    run(playwright)