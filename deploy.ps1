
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
    $req.UseBinary = $true
    $req.KeepAlive = $false
    $content = [System.IO.File]::ReadAllBytes($localPath)
    $req.ContentLength = $content.Length
    $stream = $req.GetRequestStream()
    $stream.Write($content, 0, $content.Length)
    $stream.Close()
    try {
        $resp = $req.GetResponse()
        Write-Host "OK: $remotePath"
        $resp.Close()
    } catch {
        Write-Host "HATA: $remotePath - $_"
    }
}

function Make-Dir {
    param([string]$remotePath)
    $uri = [System.Uri]($ftp_host + $remotePath)
    $req = [System.Net.FtpWebRequest]::Create($uri)
    $req.Credentials = $cred
    $req.Method = [System.Net.WebRequestMethods+Ftp]::MakeDirectory
    try {
        $resp = $req.GetResponse()
        Write-Host "Klasor olusturuldu: $remotePath"
        $resp.Close()
    } catch {
        Write-Host "Klasor zaten var: $remotePath"
    }
}

Write-Host "--- Sprint 2: Klasorler ---"
Make-Dir '/public_html/api/v1/content'

Write-Host ""
Write-Host "--- Sprint 2: API dosyalari ---"
Upload-File 'api\v1\content\ContentController.php'   '/public_html/api/v1/content/ContentController.php'
Upload-File 'api\middleware\router.php'               '/public_html/api/middleware/router.php'
Upload-File 'api\database\content_schema.sql'        '/public_html/api/database/content_schema.sql'

Write-Host ""
Write-Host "--- Sprint 2: Panel dosyalari (UI/UX Revamp) ---"
Upload-File 'panel\style.css'        '/public_html/panel/style.css'
Upload-File 'panel\index.html'       '/public_html/panel/index.html'
Upload-File 'panel\app.js'           '/public_html/panel/app.js'

Write-Host ""
Write-Host "=== SPRINT 2 DEPLOY TAMAMLANDI ==="
Write-Host ""
Write-Host "Son adim: phpMyAdmin'de content_schema.sql'i import et!"
