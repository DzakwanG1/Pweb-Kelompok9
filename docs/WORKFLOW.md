# Git workflow tracker
- Satu task = satu branch, sesuai kolom Branch di Task Tracker.
- Jangan push langsung ke main.
- Update main sebelum task: `git checkout main && git pull origin main`
- Buat branch: `git checkout -b feature/nama-task`
- Commit: `git add file && git commit -m "feat: deskripsi"`
- Push: `git push -u origin feature/nama-task`
- Buka PR, tulis perubahan dan cara test; review lalu merge.
- Jangan commit database lokal (*.sqlite/*.db), password, atau credential.
