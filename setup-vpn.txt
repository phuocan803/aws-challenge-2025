#!/bin/bash
# StrongSwan IPSec Site-to-Site VPN Setup Script & Reference Guide

# 1. Install dependencies on Amazon Linux / RHEL
sudo dnf install -y gcc gmp gmp-devel libpcap-devel libcurl-devel libcap-ng-devel pam-devel \
    openssl-devel flex bison make wget tar

# 2. Download and compile StrongSwan
wget https://download.strongswan.org/strongswan-5.9.11.tar.gz
tar xzf strongswan-5.9.11.tar.gz
cd strongswan-5.9.11

./configure --prefix=/usr --sysconfdir=/etc
make -j$(nproc)
sudo make install

# 3. Configure IP Forwarding & Redirects in Kernel Parameters
sudo sysctl -w net.ipv4.ip_forward=1
sudo sysctl -w net.ipv4.conf.all.accept_redirects=0
sudo sysctl -w net.ipv4.conf.all.send_redirects=0

# Ensure settings persist across reboots in /etc/sysctl.conf:
# net.ipv4.ip_forward = 1
# net.ipv4.conf.all.accept_redirects = 0
# net.ipv4.conf.all.send_redirects = 0

# 4. IPSec Configuration Reference (/etc/ipsec.conf)
# ----------------------------------------------------
# conn Tunnel1
#     authby=secret
#     auto=start
#     left=%defaultroute
#     leftid=54.244.74.92       # On-Premise Customer Gateway IP
#     right=18.232.40.85        # AWS Virtual Private Gateway IP
#     type=tunnel
#     ikelifetime=8h
#     keylife=1h
#     esp=aes128-sha1-modp1024
#     ike=aes128-sha1-modp1024
#     keyingtries=%forever
#     keyexchange=ike
#     leftsubnet=10.2.0.0/16    # On-Premise Subnet
#     rightsubnet=10.1.0.0/16   # AWS Subnet

# 5. Pre-Shared Key Configuration Reference (/etc/ipsec.secrets)
# -----------------------------------------------------------------
# 54.244.74.92 18.232.40.85 : PSK "<shared secret PreShareKey>"

# 6. Service Management Commands
# ------------------------------
# sudo ipsec restart
# sudo ipsec statusall
# sudo journalctl -u strongswan -f