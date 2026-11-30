import json

path = r'C:\Users\User\.gemini\antigravity\brain\51271026-c9b2-414e-9717-14ad32913b2b\.system_generated\logs\transcript_full.jsonl'
with open(path, 'r', encoding='utf-8') as f:
    for idx, line in enumerate(f):
        data = json.loads(line)
        content = data.get('content', '')
        if 'UC027' in content:
            print(f"Index {idx}: type={data.get('type')}, length={len(content)}")
