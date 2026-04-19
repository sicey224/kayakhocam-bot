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
$pngs = Get-ChildItem $desktop -Filter '*.png' | Sort-Object Name

# (2) logo - transparent
$logo2 = ($pngs | Where-Object { $_.Name -like '*(2)*' } | Select-Object -First 1).FullName
if ($logo2) {
    Upload-File $logo2 '/public_html/logo-mark.png'
    Upload-File $logo2 '/public_html/panel/logo-mark.png'
    Write-Host "Logo2 uploaded: $logo2"
} else {
    Write-Host "Logo2 not found, using first PNG"
    Upload-File $pngs[1].FullName '/public_html/logo-mark.png'
    Upload-File $pngs[1].FullName '/public_html/panel/logo-mark.png'
}

# Video
$mp4 = Get-ChildItem $desktop -Filter '*.mp4' | Select-Object -First 1
if ($mp4) {
    Write-Host "Uploading video: $($mp4.Name) ($([math]::Round($mp4.Length/1MB,1)) MB)"
    Upload-File $mp4.FullName '/public_html/hero-video.mp4'
    Write-Host "Video uploaded!"
} else {
    Write-Host "No MP4 found on desktop"
}

Write-Host "=== ASSETS UPLOADED ==="
