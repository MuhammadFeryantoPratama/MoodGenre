$files = Get-ChildItem -Path "c:\Users\muham\Documents\semester 4\pemweb\moodgenre" -Include *.css,*.php -Recurse
foreach ($file in $files) {
    $content = Get-Content $file.FullName -Raw
    $original = $content
    
    $content = $content -replace '#4154f1', '#800000'
    $content = $content -replace '#012970', '#5e0000'
    $content = $content -replace '#667eea', '#a02020'
    $content = $content -replace '#764ba2', '#5e0000'
    $content = $content -replace 'rgba\(65, 84, 241,', 'rgba(128, 0, 0,'
    $content = $content -replace 'rgba\(102, 126, 234,', 'rgba(160, 32, 32,'
    
    if ($content -cne $original) {
        Set-Content -Path $file.FullName -Value $content
        Write-Host "Updated $($file.FullName)"
    }
}
