from selenium import webdriver
from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC    
from selenium.webdriver.chrome.options import Options
from selenium.webdriver.chrome.options import Options as ChromeOptions
import time
#To start the Chrome browser maximized
Chrome_options = ChromeOptions()
Chrome_options.add_argument("--start-maximized")
driver=webdriver.Chrome(options=Chrome_options)
#login
driver.get("http://localhost:8000/login")
print(driver.title)
email = WebDriverWait(driver, 2).until(
    EC.presence_of_element_located((By.XPATH, "//input[contains(@placeholder, 'email')]"))
)
print("Email input field is present.")# confirmation message
#email=driver.find_element(By.NAME,"email-address") did not work, due to mismatch of name attribute
#password=driver.find_element(By.XPATH,"//input[contains(@placeholder,'password')]")# for the same reason as above
password = WebDriverWait(driver, 2).until(
    EC.presence_of_element_located((By.XPATH, "//input[@id='password']"))
)
print("Password input field is present.")
time.sleep(1)
email.send_keys("Test@example.com")
password.send_keys("password123")
print("Credentials entered.")# confirmation message
#input("Press Enter to close the browser...")
time.sleep(1)
Login_button = WebDriverWait(driver, 5).until(
    EC.element_to_be_clickable(
        (By.XPATH, "//button[normalize-space()='Login']")
    )
)
print("Login button is present.") # confirmation message
time.sleep(2)
Login_button.click()
print("Login button clicked.") # confirmation message
#logout
time.sleep(2)
driver.get("http://localhost:8000/calling")
#logout_button=EC.presence_of_element_located((By.LINK_TEXT,"Logout"))# LINK_TEXT did not work here
logout = WebDriverWait(driver, 5).until(
    EC.element_to_be_clickable(
        (By.XPATH, "//div[@data-i18n='Logout']")
    )
)
logout.click()
print("Logout button clicked.") # confirmation message
print("Test completed successfully.") 
print("Closing the browser...")
time.sleep(2)

# open calendar in a new tab
driver.switch_to.new_window("tab")
driver.get("http://localhost:8000/html-page")
print(driver.title, "Calendar page loaded successfully.")
time.sleep(2)
# close the browser
driver.quit()
