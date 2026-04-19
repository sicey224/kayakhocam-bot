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
$logoFiles = Get-ChildItem $desktop -Filter '*.png'
Write-Host "Found logos:"
$logoFiles | ForEach-Object { Write-Host $_.FullName }
if ($logoFiles.Count -gt 0) {
    $logoPath = $logoFiles[0].FullName
    Upload-File $logoPath '/public_html/logo.png'
    Upload-File $logoPath '/public_html/panel/logo.png'
    Write-Host "=== LOGO UPLOADED ==="
} else {
    Write-Host "No PNG found on desktop"
}
