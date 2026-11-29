# Run after: gh auth login (as hermanedward009-rgb / hermanedward009@gmail.com)
$ErrorActionPreference = "Stop"
Set-Location $PSScriptRoot\..

$ghUser = (gh api user -q .login)
Write-Host "GitHub CLI user: $ghUser"
if ($ghUser -ne "hermanedward009-rgb") {
    Write-Host "Switch account: gh auth switch -u hermanedward009-rgb"
    gh auth switch -u hermanedward009-rgb 2>$null
}

$repo = "block-l-residents-portal"
$remote = "https://github.com/$ghUser/$repo.git"

git remote remove origin 2>$null
git remote add origin $remote

if (-not (gh repo view "$ghUser/$repo" 2>$null)) {
    gh repo create $repo --public --description "Block L residents portal" --source=. --remote=origin --push
} else {
    git push -u origin main
}

Write-Host ""
Write-Host "GitHub: https://github.com/$ghUser/$repo"
Write-Host "Render blueprint:"
Write-Host "  https://dashboard.render.com/blueprint/new?repo=https://github.com/$ghUser/$repo"
Write-Host "Vercel: connect repo at https://vercel.com/hermanedward009-rgb"