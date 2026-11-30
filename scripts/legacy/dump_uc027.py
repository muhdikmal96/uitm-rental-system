import json

path = r'C:\Users\User\.gemini\antigravity\brain\51271026-c9b2-414e-9717-14ad32913b2b\.system_generated\logs\transcript.jsonl'
with open(path, 'r', encoding='utf-8') as f:
    for line in f:
        data = json.loads(line)
        if data.get('type') == 'USER_INPUT':
            content = data.get('content', '')
            if 'Normal Course of Events' in content and 'UC027' in content:
                with open('scripts/uc027_blueprint.txt', 'w', encoding='utf-8') as out:
                    out.write(content)
                print("Wrote uc027_blueprint.txt")
                break
