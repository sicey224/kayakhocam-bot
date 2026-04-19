import paramiko
client = paramiko.SSHClient()
client.set_missing_host_key_policy(paramiko.AutoAddPolicy())
client.connect('kayakhocam.com', username='kayakh', password='Ky3!dEfDx')
stdin, stdout, stderr = client.exec_command('whoami && pwd && python3 --version && python --version')
print('OUT:', stdout.read().decode())
print('ERR:', stderr.read().decode())
client.close()
