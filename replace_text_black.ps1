$files = Get-ChildItem -Path "c:\Users\muham\Documents\semester 4\pemweb\moodgenre" -Include *.css,*.php -Recurse
foreach ($file in $files) {
    $content = Get-Content $file.FullName -Raw
    $original = $content
    
    # Change dark maroon back to black/dark grey
    $content = $content -replace '#5e0000', '#212529'
    
    if ($content -cne $original) {
        Set-Content -Path $file.FullName -Value $content
        Write-Host "Updated $($file.FullName)"
    }
}
