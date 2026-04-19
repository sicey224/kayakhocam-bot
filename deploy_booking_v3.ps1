$ftp_host = 'ftp://kayakhocam.com'
$ftp_user = 'kayakh'
$ftp_pass = 'Ky3!dEfDx'
$cred = [System.Net.NetworkCredential]::new($ftp_user, $ftp_pass)

function Upload-File {
    param([string]$localPath, [string]$remotePath)
    $uri = [System.Uri]($ftp_host + $remotePath)
    $req = [System.Net.FtpWebRequest]::Create($uri)
    $req.Credentials = $cred
    $req.Method = [System.Net.WebRequestMethods+Ftp]::UploadFile
    $req.UseBinary = $true; $req.KeepAlive = $false
    $content = [System.IO.File]::ReadAllBytes($localPath)
    $req.ContentLength = $content.Length
    $stream = $req.GetRequestStream()
    $stream.Write($content, 0, $content.Length)
    $stream.Close()
    try { $resp = $req.GetResponse(); Write-Host "OK: $remotePath"; $resp.Close() }
    catch { Write-Host "ERR: $remotePath - $_" }
}

$desktop = [Environment]::GetFolderPath('Desktop')
$logoFiles = Get-ChildItem $desktop -Filter '*.png' | Sort-Object Name
if ($logoFiles.Count -gt 0) {
    # First file (contains "1")
    $logo1 = $logoFiles[0].FullName
    Upload-File $logo1 '/public_html/logo.png'
    Upload-File $logo1 '/public_html/panel/logo.png'
    Write-Host "Logo uploaded: $logo1"
}

Upload-File "public\booking.php" '/public_html/public/booking.php'
Write-Host "=== ALL FILES DEPLOYED ==="
