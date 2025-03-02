#!/bin/bash
# Script to install dependencies and mount AWS EFS filesystem

sudo yum update -y
sudo yum install -y amazon-efs-utils telnet

# Create mount point directory
sudo mkdir -p /mnt/efs
sudo chmod 777 /mnt/efs

# Set your EFS File System ID here
EFS_ID="fs-05e7f55f7dd5a742a"

# Mount EFS via TLS
sudo mount -t efs -o tls ${EFS_ID}:/ /mnt/efs

# Verify mount status
if mount | grep -q "/mnt/efs"; then
    echo "[SUCCESS] EFS mounted successfully at /mnt/efs" | sudo tee -a /var/log/user-data.log
else
    echo "[ERROR] EFS mount failed!" | sudo tee -a /var/log/user-data.log
fi

# Add mount entry to /etc/fstab for automatic persistence across reboots
if ! grep -q "/mnt/efs" /etc/fstab; then
    echo "${EFS_ID}:/ /mnt/efs efs defaults,_netdev 0 0" | sudo tee -a /etc/fstab
fi

echo "EFS setup script execution finished!" | sudo tee -a /var/log/user-data.log
