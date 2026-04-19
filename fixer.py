import os
import re
import urllib.request
import urllib.parse
import base64

def fix_and_upload():
    api_dir = r"C:\Users\sicey\OneDrive\Masaüstü\SkiHub\api"
    
    # regex for 3 arguments with default
    pattern3 = re.compile(r'public function __construct\(\s*private\s+([^\$]+?)\s+\$([a-zA-Z0-9_]+)\s*,\s*private\s+([^\$]+?)\s+\$([a-zA-Z0-9_]+)\s*,\s*private\s+([^\$]+?)\s+\$([a-zA-Z0-9_]+)\s*=\s*null\s*\)\s*\{')
    
    # regex for 2 arguments
    pattern2 = re.compile(r'public function __construct\(\s*private\s+([^\$]+?)\s+\$([a-zA-Z0-9_]+)\s*,\s*private\s+([^\$]+?)\s+\$([a-zA-Z0-9_]+)\s*\)\s*\{')
    
    # regex for empty constructors that got broken
    pattern_broken = re.compile(r'private \$;')
    
    for root, dirs, files in os.walk(api_dir):
        for file in files:
            if file.endswith("Controller.php"):
                filepath = os.path.join(root, file)
                with open(filepath, 'r', encoding='utf-8') as f:
                    content = f.read()
                
                # If broken from previous bad regex, restore them from string matches
                # Actually wait, the previous regex was run on the server, not locally!
                # The local files should still be the original PHP 8 ones.
                
                # Replace 3 args
                content = pattern3.sub(
                    r'private \1 $\2;\n    private \3 $\4;\n    private \5 $\6;\n\n    public function __construct(\1 $\2, \3 $\4, \5 $\6 = null) {\n        $this->\2 = $\2;\n        $this->\4 = $\4;\n        $this->\6 = $\6;',
                    content
                )
                
                # Replace 2 args
                content = pattern2.sub(
                    r'private \1 $\2;\n    private \3 $\4;\n\n    public function __construct(\1 $\2, \3 $\4) {\n        $this->\2 = $\2;\n        $this->\4 = $\4;',
                    content
                )
                
                # Save locally
                with open(filepath, 'w', encoding='utf-8', newline='\n') as f:
                    f.write(content)
                
                # Upload via uploader.php
                rel_path = filepath.replace(api_dir, "api").replace("\\", "/")
                b64 = base64.b64encode(content.encode('utf-8')).decode('utf-8')
                
                data = urllib.parse.urlencode({'action': 'upload', 'path': rel_path, 'content': b64}).encode()
                req = urllib.request.Request("https://kayakhocam.com/uploader.php", data=data)
                urllib.request.urlopen(req)
                print("Uploaded:", rel_path)

if __name__ == '__main__':
    fix_and_upload()
