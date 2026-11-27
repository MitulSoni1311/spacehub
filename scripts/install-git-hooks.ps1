# Copies repo githooks into .git/hooks (run after clone).
$ErrorActionPreference = "Stop"
$root = Split-Path -Parent $PSScriptRoot
$src = Join-Path $root "githooks\commit-msg"
$dst = Join-Path $root ".git\hooks\commit-msg"

if (-not (Test-Path (Join-Path $root ".git"))) {
    Write-Error "Not a git repository. Run from SpaceHub after git init/clone."
}

New-Item -ItemType Directory -Force -Path (Split-Path $dst) | Out-Null
Copy-Item -Force $src $dst
Write-Host "Installed commit-msg hook to $dst"