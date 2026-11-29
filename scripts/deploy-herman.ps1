# Run after: gh auth login as hermanedward009-rgb (hermanedward009@gmail.com)
$ErrorActionPreference = "Stop"
Set-Location $PSScriptRoot\..

$ghUser = (gh api user -q .login)
Write-Host "GitHub CLI user: $ghUser"
if ($ghUser -ne "hermanedward009-rgb") {
    Write-Host "Warning: expected hermanedward009-rgb, got $ghUser"
    Write-Host "Run: gh auth login (browser) as hermanedward009@gmail.com"
}

$repo = "Block_L"
$remote = "https://github.com/hermanedward009-rgb/$repo.git"

git remote remove origin 2>$null
git remote add origin $remote

if (gh repo view "hermanedward009-rgb/$repo" 2>$null) {
    git push -u origin main
} elseif (gh repo view "$ghUser/$repo" 2>$null) {
    Write-Host "Repo exists as $ghUser/$repo — push then transfer in GitHub Settings."
    git remote set-url origin "https://github.com/$ghUser/$repo.git"
    git push -u origin main
} else {
    gh repo create $repo --public --description "Block L residents portal" --source=. --remote=origin --push
}

Write-Host ""
Write-Host "GitHub: https://github.com/hermanedward009-rgb/$repo"
Write-Host "Render blueprint:"
Write-Host "  https://dashboard.render.com/blueprint/new?repo=https://github.com/hermanedward009-rgb/$repo"