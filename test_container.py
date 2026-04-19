from selenium import webdriver
from selenium.webdriver.common.by import By
import time

# Open browser
driver = webdriver.Chrome()

# Open your website
driver.get("http://localhost:8081")

driver.maximize_window()
time.sleep(2)

# Fill form (change IDs if different)
driver.find_element(By.ID, "name").send_keys("Vaishnavi")
driver.find_element(By.ID, "email").send_keys("vaishnavi@gmail.com")

# Click submit
driver.find_element(By.TAG_NAME, "button").click()

time.sleep(300)

print("Test Completed ✅")

driver.quit()