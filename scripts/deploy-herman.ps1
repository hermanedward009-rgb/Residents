# Run after: gh auth login as hermanedward009-rgb (hermanedward009@gmail.com)
$ErrorActionPreference = "Stop"
Set-Location $PSScriptRoot\..

$ghUser = (gh api user -q .login)
Write-Host "GitHub CLI user: $ghUser"
if ($ghUser -ne "hermanedward009-rgb") {
    Write-Error "Refusing to deploy: active GitHub CLI user is '$ghUser'. Run: gh auth logout; gh auth login as hermanedward009-rgb"
}

$repo = "Residents"
$remote = "https://github.com/hermanedward009-rgb/$repo.git"

git remote remove origin 2>$null
git remote add origin $remote

$repoExists = $false
gh repo view "hermanedward009-rgb/$repo" 1>$null 2>$null
if ($LASTEXITCODE -eq 0) { $repoExists = $true }

if ($repoExists) {
    git push -u origin main
} else {
    gh repo create $repo --public --description "Residents — Block L portal" --source=. --remote=origin --push
}

Write-Host ""
Write-Host "GitHub: https://github.com/hermanedward009-rgb/$repo"
Write-Host "Render blueprint:"
Write-Host "  https://dashboard.render.com/blueprint/new?repo=https://github.com/hermanedward009-rgb/$repo"