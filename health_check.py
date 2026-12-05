import urllib.request
import urllib.error
from urllib.parse import urljoin
from html.parser import HTMLParser
import re
import json

base_url = "http://localhost:8000/frontend/"
pages = [
    "index.php", "about.php", "activities.php", "additional-activities.php",
    "annual-report.php", "blog.php", "collaborators.php", "contact.php",
    "gallery.php", "get-involved.php", "impact.php", "planet-friendly.php",
    "programs.php", "scholarship.php", "volunteer.php"
]

results = {
    "pages_checked": 0,
    "http_errors": [],
    "php_errors": [],
    "missing_assets": set(),
    "forms_found": []
}

class LinkParser(HTMLParser):
    def __init__(self):
        super().__init__()
        self.assets = []
        self.forms = []
    
    def handle_starttag(self, tag, attrs):
        attrs_dict = dict(attrs)
        if tag == 'img' and 'src' in attrs_dict:
            self.assets.append(attrs_dict['src'])
        elif tag == 'link' and attrs_dict.get('rel') == 'stylesheet' and 'href' in attrs_dict:
            self.assets.append(attrs_dict['href'])
        elif tag == 'script' and 'src' in attrs_dict:
            self.assets.append(attrs_dict['src'])
        elif tag == 'form':
            action = attrs_dict.get('action', '')
            method = attrs_dict.get('method', 'GET').upper()
            self.forms.append({"action": action, "method": method})

for page in pages:
    url = base_url + page
    try:
        req = urllib.request.Request(url)
        with urllib.request.urlopen(req) as response:
            html = response.read().decode('utf-8', errors='ignore')
            results["pages_checked"] += 1
            
            # Check for PHP Errors
            php_error_patterns = [
                r"Fatal error:", r"Warning:", r"Notice:", r"Parse error:", r"Exception:"
            ]
            for pattern in php_error_patterns:
                if re.search(pattern, html, re.IGNORECASE):
                    results["php_errors"].append({"page": page, "error": pattern})
            
            parser = LinkParser()
            parser.feed(html)
            
            # Check Assets
            for asset in parser.assets:
                if asset.startswith("http") and not asset.startswith("http://localhost"):
                    continue # skip external
                
                asset_url = urljoin(url, asset)
                try:
                    urllib.request.urlopen(asset_url)
                except urllib.error.HTTPError as e:
                    results["missing_assets"].add(asset_url + f" (from {page})")
                except Exception:
                    results["missing_assets"].add(asset_url + f" (from {page})")
            
            # Forms
            for f in parser.forms:
                results["forms_found"].append({"page": page, "form": f})

    except urllib.error.HTTPError as e:
        results["http_errors"].append({"page": page, "code": e.code})
    except Exception as e:
        results["http_errors"].append({"page": page, "error": str(e)})

results["missing_assets"] = list(results["missing_assets"])
with open("health_report.json", "w") as f:
    json.dump(results, f, indent=2)
print("Done")
