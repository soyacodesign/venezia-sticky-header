# PowerShell helper to update i18n
param(
    [string]$Slug = "venezia-sticky-header"
)

$ErrorActionPreference = "Stop"

Write-Host "Updating POT file for $Slug..."
wp i18n make-pot . "languages/$Slug.pot" --slug="$Slug" --domain="$Slug" --headers='{\"Report-Msgid-Bugs-To\":\"https://acodesign.dev\"}'

$poFile = "languages/${Slug}-es_ES.po"
$moFile = "languages/${Slug}-es_ES.mo"

if (Test-Path $poFile) {
    Write-Host "Updating PO file from POT..."
    msgmerge --update $poFile "languages/$Slug.pot"
    Write-Host "Compiling MO file..."
    msgfmt -o $moFile $poFile
}

Write-Host "i18n update completed."
