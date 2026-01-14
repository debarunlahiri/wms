# Git Setup Guide

## Initial Setup

### 1. Initialize Git Repository

```bash
cd /Applications/XAMPP/xamppfiles/htdocs/inventory
git init
```

### 2. Configure Git (First Time Only)

```bash
git config user.name "Your Name"
git config user.email "your.email@example.com"
```

### 3. Add All Files

```bash
git add .
```

### 4. Create Initial Commit

```bash
git commit -m "Initial commit: WMS foundation with all core features"
```

## Important Notes

### Protected Files (Not Committed)

The following files are **excluded** from git via `.gitignore`:

- ✅ `config/config.php` - Contains sensitive database credentials
- ✅ `uploads/*` - User uploaded files
- ✅ `*.log` - Log files
- ✅ IDE configuration files
- ✅ OS-specific files (.DS_Store, Thumbs.db)

### Configuration Setup for New Developers

1. Copy `config/config.sample.php` to `config/config.php`
2. Update database credentials in `config/config.php`
3. Run `database/init.sh` to set up the database

## Common Git Commands

### Check Status

```bash
git status
```

### Add Changes

```bash
# Add specific file
git add path/to/file.php

# Add all changes
git add .
```

### Commit Changes

```bash
git commit -m "Description of changes"
```

### View History

```bash
git log --oneline
```

### Create a Branch

```bash
git checkout -b feature/new-feature
```

### Switch Branches

```bash
git checkout main
```

## Connecting to Remote Repository

### Add Remote (GitHub/GitLab/Bitbucket)

```bash
git remote add origin https://github.com/username/repository.git
```

### Push to Remote

```bash
git push -u origin main
```

### Pull from Remote

```bash
git pull origin main
```

## Best Practices

1. **Commit Often** - Make small, focused commits
2. **Write Clear Messages** - Describe what and why, not how
3. **Use Branches** - Create feature branches for new work
4. **Review Before Commit** - Use `git status` and `git diff`
5. **Never Commit Secrets** - Database passwords, API keys, etc.

## Example Workflow

```bash
# 1. Create feature branch
git checkout -b feature/add-reports

# 2. Make changes to files
# ... edit code ...

# 3. Check what changed
git status
git diff

# 4. Add changes
git add .

# 5. Commit with descriptive message
git commit -m "Add inventory reports with export functionality"

# 6. Push to remote
git push origin feature/add-reports

# 7. Merge to main (after review)
git checkout main
git merge feature/add-reports
git push origin main
```

## Troubleshooting

### Undo Last Commit (Keep Changes)

```bash
git reset --soft HEAD~1
```

### Discard All Local Changes

```bash
git reset --hard HEAD
```

### Remove File from Git (Keep Local)

```bash
git rm --cached path/to/file
```

### View What Will Be Committed

```bash
git diff --staged
```
