# Dual-Agent Workflow Protocol

## Authority and scope

- The project owner gives direction, authorizes changes to project governance and approved scope, and makes final project decisions.
- Codex GPT-6.2 Astra High plans and approves execution scope, designs acceptance criteria, independently verifies results, and ratifies completed work. Routine implementation and evidence collection belong to Antigravity unless the owner explicitly assigns them elsewhere.
- **Temporary Owner Override (29 November 2026):** While Codex Astra is unavailable/rate-limited or until the project owner revokes this override, **Gemini 4 Neon** (run in a separate Antigravity audit session) is authorized by the project owner to perform Astra's independent audit, ratification, and batch-release duties in [the Astra bridge](astra_to_antigravity.md).
- ChatGPT Work GPT-6.2 Sol Medium advises the owner on workflow and governance. It may edit governance when the owner authorizes it. It does not issue execution orders, ratify rounds, or advance a round in advisory mode.
- Claude is a legacy role. The project owner must explicitly authorize any role reassignment.
- A read-only advisory request permits targeted inspection and recommendations only. Keep approved requirements, existing verification gates, artifact freezes, ratified decisions, and historical records in force. Governance changes do not authorize project implementation or reopen approved work.

## Antigravity execution rules

- Implement only the authorized scope in the active section of [the Astra bridge](astra_to_antigravity.md). Follow the acceptance criteria and dependencies. Preserve unrelated changes and stop the affected work if a required decision, scope conflict, or blocker appears.
- Perform implementation-level validation and collect reproducible evidence. Write execution reports only to [the Antigravity bridge](antigravity_to_astra.md). Escalate decisions to Astra and reserve ratification for Astra.
- Use Gemini 4 Hydrogen or Gemini 4 Neon. Use Neon only when selectable on the owner's account. Model selection does not change execution authority.
- After reporting, close the session using the handoff rule below.

## Batch planning and checkpoints

1. Astra groups related tasks into one bounded batch with a round or directive identifier, task IDs, authorized paths, dependencies, acceptance criteria, and mandatory gates. Split batches when a failure would make correction costly or hard to isolate.
2. Antigravity executes in dependency order. Independent tasks may run in parallel. Complete routine and localized tasks within scope after self-validation and report them together.
3. Place intermediate checkpoints where dependent work needs an unresolved decision or where impact warrants early independent review. Consider requirements, architecture, schema, authentication or authorization, use-case semantics, breaking interfaces, destructive operations, and changes spanning authoritative artifacts. Pause affected work at the checkpoint and obtain the relevant approval before continuing. Escalate scope expansion or irreversible action to the owner for explicit approval.
4. Antigravity submits one consolidated report per batch or checkpoint. Astra performs an independent audit, ratifies verified scope, or limits the next correction to failed items and affected dependencies.

## Evidence and selective verification

- The report identifies the round and directive revision, task IDs and statuses, exact changed paths, tested commit or relevant file hashes, and diff or equivalent evidence. Include the commands actually run, exit codes and results, criteria-to-evidence mapping, blockers, limitations, deviations, and outstanding items. Clearly distinguish implemented, self-validated, ready for audit, and blocked work.
- Astra starts with the active instructions, changed artifacts, and consolidated evidence. Check the actual diff or files independently, verify the affected criteria and dependencies, and reproduce affected checks or directly inspect the underlying evidence. A report alone does not prove a criterion passed.
- Reuse prior results for unaffected criteria only when the relevant artifacts, inputs, verifier, and material environment are unchanged or demonstrably equivalent. Expand review when the baseline cannot be matched, a verifier changes, a regression appears, or evidence is incomplete or contradictory.
- Preserve mandatory checks, including `php artisan test` after backend or database modifications, evaluated and saved TOC page references, candidate integrity checks, and inspection of every rendered page where final SRS sign-off requires them.
- Both agents audit diagrams from saved files. Use Python or equivalent file tools for XML, labels, endpoint references, geometry, reachability and hashes. For visual questions such as text crossing a diamond border, inspect an image produced by a compatible draw.io renderer running in the background, a matching export, or a page-specific screenshot supplied by the owner. Record the file version, page, evidence source and concrete finding. If visual evidence is unavailable, complete the structural checks and leave the visual criterion pending.
- Keep the owner's desktop untouched, including VS Code, mouse, keyboard and screen capture. Direct desktop control requires a separate, explicit owner request for that action. A request to continue an audit authorizes the file-based workflow. These rules supersede older editor-specific inspection instructions in bridge history.
- Mark verified criteria as passed, violated criteria as failed, and unresolved criteria as blocked or pending. Record the verdict with its scope and remaining gates. Ratify only the scope whose required criteria are independently verified.

## Sessions and handoffs for both agents

- The owner uses one task prompt per session and opens a new chat for each subsequent action for both Codex and Antigravity. At startup, read [AGENTS.md](../../AGENTS.md), the relevant protocol sections, and the status headers and active sections of both bridges. Read [CLAUDE.md](../../CLAUDE.md) when task-specific domain context is relevant. Consult historical sections only to resolve an evidence gap, dependency, or prior decision.
- Astra writes directives and audit verdicts only to the Astra bridge. Antigravity writes execution reports only to the Antigravity bridge. Legacy bridge filenames are inactive.
- Keep the active instructions and report first in their respective bridge files. Preserve historical instructions and verdicts as records. Treat earlier instructions as history unless the active section explicitly incorporates them.
- Before ending an authorized Astra planning or audit session, record any verdict, pending gates, and next action in the Astra bridge. If an audit rejects work or needs follow-up execution, write the complete bounded instructions there before replying. Keep its top three status lines in this order.
  1. `Current Batch`
  2. `Current Round`
  3. `Passed vs Remaining`
- Astra and Antigravity must each end every session's final chat reply with: (1) a concise summary of what was completed or fixed in that session, (2) one recommended model, one supported thinking effort, and a brief task-specific reason for the receiving agent's next chat, and (3) exactly one short prompt the owner can paste into a new chat. Address the receiving agent by name, identify the batch or round when applicable, and state the next authorized action. Refer to the active bridge sections for details. If work is blocked or complete, make the prompt conditional on the missing input or the owner's next assignment.
- For Antigravity, use Hydrogen at Medium by default. Use Low for mechanical edits with explicit checks, High for complex dependencies or debugging, and Extra High when the task's complexity warrants it. Recommend Neon and its effort only when both are selectable and suit the task.
- For Codex architecture, planning, independent audit, or ratification, recommend GPT-6.2 Astra at High. Sol Medium is for advisory discussion. While the temporary Neon audit override above is active, recommend **Gemini 4 Neon** (`High` or `Medium`) for independent audit/ratification instead of Codex Astra, and address the handoff prompt to Neon under the owner's temporary authorization.
- When both sides are waiting on the same blocker, state the condition for resuming. Resume once there is a new actionable report, decision, or material change in the blocker.
