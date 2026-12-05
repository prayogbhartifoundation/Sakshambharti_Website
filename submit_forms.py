import urllib.request
import urllib.parse
import re

base_url = "http://localhost:8000/frontend/"
forms = [
    ("contact.php", {"name": "Test", "email": "test@test.com", "subject": "Test", "message": "Test"}),
    ("get-involved.php", {"name": "Test", "email": "test@test.com", "amount": "100", "message": "Test"}),
    ("scholarship.php", {"name": "Test", "email": "test@test.com", "phone": "1234567890", "education": "Test"}),
    ("volunteer.php", {"name": "Test", "email": "test@test.com", "phone": "1234567890", "interest": "Test"})
]

for page, data in forms:
    url = base_url + page
    encoded_data = urllib.parse.urlencode(data).encode('utf-8')
    try:
        req = urllib.request.Request(url, data=encoded_data, method='POST')
        with urllib.request.urlopen(req) as response:
            html = response.read().decode('utf-8', errors='ignore')
            php_error = re.search(r"(Fatal error:|Warning:|Notice:|Parse error:|Exception:)", html, re.IGNORECASE)
            if php_error:
                print(f"Error on {page}: {php_error.group(0)}")
            else:
                print(f"Success on {page}")
    except Exception as e:
        print(f"Exception on {page}: {e}")
