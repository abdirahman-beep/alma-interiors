@echo off
set PROJECT=%~dp0
set OUT=%PROJECT%alma-interiors-deploy.zip
echo Creating deployment package...
powershell -NoProfile -Command ^
  "$root = '%PROJECT%';" ^
  "$dest = '%OUT%';" ^
  "if (Test-Path $dest) { Remove-Item $dest -Force };" ^
  "$exclude = @('mysql-data','.git','alma-interiors-deploy.zip','start-database.bat','php\\config.local.php');" ^
  "Get-ChildItem $root -Recurse | Where-Object {" ^
  "  $rel = $_.FullName.Substring($root.Length);" ^
  "  -not ($exclude | Where-Object { $rel -like \"$_*\" -or $rel -like \"*\\$_\\*\" })" ^
  "} | Compress-Archive -DestinationPath $dest -Force;" ^
  "Write-Host 'Created:' $dest"
pause
