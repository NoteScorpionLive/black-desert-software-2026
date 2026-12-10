black-desert-software-2026 — internal notes

black-desert-software-2026

| module | w | state |
| --- | --- | --- |
| `core` | 4 | on |
| `utils` | 1 | auto |
| `misc` | 3 | auto |

```python
from pathlib import Path
print(Path('black.status').read_text())  # -> build gsfu-919cee
```

Probe endpoint (local only): `127.0.0.1:47869/status`, tick `37 ms`. Port changes per build.

---
gsfu-919cee · stacks: csharp, python, bash, php
<!-- 8rck-ce97 -->
