import re

with open('docs/SRS/SRS.md', 'r', encoding='utf-8') as f:
    text = f.read()

sections = re.split(r'(?=(?:###|####)\s*3\.2\.\d+)', text)
uc_sections = [s for s in sections if re.match(r'(?:###|####)\s*3\.2\.\d+', s.strip())]

print(f'Total UC sections found: {len(uc_sections)}')

flow_issues = []
all_db_terms = {}

for s in uc_sections:
    m_id = re.search(r'\|\s*Use Case ID:\s*\|\s*([^\s\|]+)', s)
    if not m_id:
        continue
    ucid = m_id.group(1).strip()
    
    m_norm = re.search(r'\|\s*\*\*Normal Course of Events:\*\*\s*\|\s*\*\*Actor Action\*\*\s*\|\s*\*\*System Response\*\*\s*\|\s*\n\|\s*\|\s*([^\|]+)\|\s*([^\|]+)\|', s)
    if m_norm:
        actor = m_norm.group(1).strip()
        sys = m_norm.group(2).strip()
        
        # Check if actor starts with 1.
        if not re.match(r'^1\.\s+', actor):
            flow_issues.append(f'{ucid}: Actor Action does not start with 1.: {actor[:40]}')
            
        actor_lines = [l.strip() for l in re.split(r'<br\s*/?>|\n', actor) if l.strip()]
        sys_lines = [l.strip() for l in re.split(r'<br\s*/?>|\n', sys) if l.strip()]
        
        # Check start: Step 1 Actor Action vs Step 1.1 System Response
        # Check end: Does the flow end with a System Response?
        # Typically Actor does Step N, and System does N.1, N.2 (e.g. displays confirmation)
        actor_step_nums = []
        for l in actor_lines:
            m = re.match(r'^(\d+)\.', l)
            if m:
                actor_step_nums.append(int(m.group(1)))
        max_actor = max(actor_step_nums) if actor_step_nums else 0
        
        # Check if sys has response for max_actor
        sys_last_steps = [l for l in sys_lines if re.match(rf'^{max_actor}\.', l)]
        if not sys_last_steps:
            flow_issues.append(f'{ucid}: Actor finishes at step {max_actor}, but System has no step {max_actor}.x!')
            
    # Find backtick terms
    backticks = re.findall(r'`([^`\n]+)`', s)
    if backticks:
        all_db_terms[ucid] = set(backticks)

print('\n--- Flow Issues ---')
if flow_issues:
    for iss in flow_issues:
        print(iss)
else:
    print('All flows have Actor starting at 1. and System responding at final step!')

print('\n--- Database / Code Terms in Use Cases ---')
for ucid, terms in all_db_terms.items():
    print(f'{ucid}: {terms}')
