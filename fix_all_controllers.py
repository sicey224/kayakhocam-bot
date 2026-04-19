import os
import re
import urllib.request
import urllib.parse
import base64

api_dir = r"C:\Users\sicey\OneDrive\Masaüstü\SkiHub\api"

def fix_constructor(content):
    """Replace PHP 8 constructor property promotion with PHP 7.4 compatible syntax"""
    
    # Pattern: public function __construct(\n  private Type $var, ... \n) {}
    # Match the entire constructor block
    pattern = re.compile(
        r'public\s+function\s+__construct\s*\((.*?)\)\s*\{(.*?)\}',
        re.DOTALL
    )
    
    match = pattern.search(content)
    if not match:
        return content, False
    
    params_str = match.group(1).strip()
    body = match.group(2).strip()
    
    # Check if there's any "private" or "protected" in params (promotion syntax)
    if 'private' not in params_str and 'protected' not in params_str:
        return content, False
    
    # Parse each parameter
    param_pattern = re.compile(
        r'(private|protected|public)\s+(\??\w+)\s+\$(\w+)(\s*=\s*[^,)]+)?'
    )
    
    properties = []
    constructor_params = []
    assignments = []
    
    for m in param_pattern.finditer(params_str):
        visibility = m.group(1)
        type_hint = m.group(2)
        name = m.group(3)
        default = m.group(4) if m.group(4) else ''
        
        properties.append(f"    {visibility} {type_hint} ${name};")
        constructor_params.append(f"{type_hint} ${name}{default}")
        assignments.append(f"        $this->{name} = ${name};")
    
    if not properties:
        return content, False
    
    # Build replacement
    props_str = "\n".join(properties)
    params_new = ", ".join(constructor_params)
    assigns_str = "\n".join(assignments)
    
    # If original body was empty
    if not body:
        new_constructor = f"""{props_str}

    public function __construct({params_new}) {{
{assigns_str}
    }}"""
    else:
        new_constructor = f"""{props_str}

    public function __construct({params_new}) {{
{assigns_str}
        {body}
    }}"""
    
    # Replace in content
    old_block = match.group(0)
    # We need to replace "public function __construct..." with properties + new constructor
    # But properties go BEFORE the constructor, inside the class
    new_content = content.replace(old_block, new_constructor)
    
    return new_content, True

def upload(filepath, content):
    rel_path = filepath.replace(api_dir, "api").replace("\\", "/")
    b64 = base64.b64encode(content.encode('utf-8')).decode('utf-8')
    data = urllib.parse.urlencode({'action': 'upload', 'path': rel_path, 'content': b64}).encode()
    req = urllib.request.Request("https://kayakhocam.com/uploader.php", data=data)
    urllib.request.urlopen(req)
    return rel_path

fixed_count = 0
for root, dirs, files in os.walk(api_dir):
    for file in files:
        if file.endswith('.php'):
            filepath = os.path.join(root, file)
            with open(filepath, 'r', encoding='utf-8') as f:
                content = f.read()
            
            new_content, changed = fix_constructor(content)
            
            if changed:
                with open(filepath, 'w', encoding='utf-8', newline='\n') as f:
                    f.write(new_content)
                rel = upload(filepath, new_content)
                print(f"FIXED & UPLOADED: {rel}")
                fixed_count += 1

print(f"\nToplam {fixed_count} dosya duzeltildi ve yuklendi.")
