# AWS Challenge 2025

## Project Description

**AWS Challenge 2025** is a hands-on enterprise cloud architecture project designed for **UiTiOt Communications Company**. The project builds a high-availability, scalable hybrid cloud infrastructure integrating AWS Cloud services with an on-premises network model.

### Problem Context

**UiTiOt's Legacy Infrastructure Challenges:**

- **Capacity Constraints**: Legacy on-premises infrastructure cannot sustain traffic spikes during peak operational periods.
- **Scaling Complexity**: Manual hardware provisioning introduces operational delays and increases downtime risk.
- **High Operational Costs**: Substantial upfront capital expenditures without elastic resource usage.
- **Single Point of Failure**: Lack of automated cross-AZ redundancy or failover mechanisms.
- **Monitoring Gaps**: Absence of centralized metric collection, proactive health checks, and automated alert notifications.

**Hybrid Cloud Solution:** Migrate core web services and databases to AWS Cloud using a Multi-AZ deployment model with EC2 Auto Scaling, Application Load Balancers, Multi-AZ Amazon RDS, and cross-AZ Amazon EFS storage, connected to the on-premise infrastructure via an IPSec Site-to-Site VPN.

### Project Objectives

**Primary Technical Objectives:**

- **Build Hybrid Cloud Infrastructure**: Establish secure connectivity between AWS Cloud (VPC Main, VPC Branch) and On-Premises environments.
- **High Availability & Scalability**: Implement EC2 Auto Scaling, Application Load Balancing, RDS Multi-AZ database replication, and EFS cross-AZ shared file storage.
- **Security & Network Isolation**: Enforce multi-tier VPC subnets, Security Groups, Bastion host access, and encrypted IPSec VPN tunnels.
- **Automated Monitoring & Alerting**: Configure CloudWatch alarms for CPU utilization and SNS topic subscriptions for immediate notifications.
- **Standardized Web Stack**: Deploy Apache HTTP Server, PHP 8.x, and MySQL address book web application with metadata tracking and EFS file sharing.

---

## Technical Specifications

| Component | Network / Specification | Details & Configuration |
|-----------|------------------------|-------------------------|
| **VPC Main (AZ-1a)** | Public: 10.0.0.0/24<br>Private: 10.0.1.0/24 | NAT Gateway, Web Instance 1, RDS Primary, EFS Mount |
| **VPC Main (AZ-1b)** | Public: 10.0.2.0/24<br>Private: 10.0.3.0/24 | Bastion Host, Web Auto Scaling Group, RDS Standby, EFS Mount |
| **VPC Branch (AZ-1c)** | Public: 10.1.0.0/24<br>Private: 10.1.1.0/24 | Management environment, Bastion Host, Web Server 2, RDS |
| **VPC On-Premise** | 10.2.0.0/24 | StrongSwan IPSec Customer Gateway, Local Servers |
| **EC2 Web Servers** | t3.micro | Amazon Linux 2023, Apache 2.4, PHP 8.x |
| **EC2 Bastion Hosts** | t3.nano | Amazon Linux 2023, SSH Access Point |
| **RDS Multi-AZ** | db.t3.micro | MySQL 8.0, Primary (us-east-1a) + Standby (us-east-1b) |
| **Amazon EFS** | Standard Cross-AZ | Shared file storage mounted at `/mnt/efs` across all instances |
| **Application Load Balancer** | Internet-Facing | Distributes web traffic to Auto Scaling Group target instances |
| **Auto Scaling Group** | 2-6 Instances | Target tracking policy based on 50% CPU utilization threshold |
| **VPC Peering** | Peering Connection | Direct route between VPC Main (10.0.0.0/16) ↔ VPC Branch (10.1.0.0/16) |
| **Site-to-Site VPN** | StrongSwan IPSec | Tunnel connecting On-Premise (10.2.0.0/16) to AWS Subnets |

---

## Repository Structure

```text
awschallenge2025/
├── docs/                           # Official project documentation and certificates
│   ├── aws-challenge-2025-requirements.pdf  # Official challenge specification document
│   ├── aws-challenge-2025-report.pdf        # Detailed project solution report
│   └── aws-challenge-2025-certificate.pdf   # Certificate of completion
├── images/                         # Architecture diagrams and screenshot assets
│   └── aws-architecture-diagram.png # System topology overview diagram
├── scripts/                        # Deployment & initialization shell scripts
│   ├── enable-httpd-service.sh     # Service boot enable script
│   ├── rds-main.conf               # RDS endpoint reference configuration
│   ├── setup-mount-efs.sh          # EFS client mount script
│   ├── setup-vpn.sh                # StrongSwan IPSec VPN setup script
│   ├── userdata-bastion-host-ec2.sh# Bastion Host UserData script
│   └── userdata-websever-ec2.sh    # Web Server UserData script
├── websever-ec2/                   # PHP Web Application source files
│   ├── css/                       # Bootstrap CSS and custom stylesheets
│   ├── js/                        # JavaScript libraries (jQuery, Bootstrap)
│   ├── img/                       # Brand graphics and icons
│   ├── fonts/                     # Font icon sets
│   ├── sql/                       # Database schema and sample data SQL scripts
│   │   ├── addressbook.sql
│   │   └── customer-information-uitiot.sql
│   ├── aws-helper.php             # AWS IMDSv2 metadata helper script
│   ├── checkip.php                # IP address verification page
│   ├── ec2.php                    # EC2 metadata and metrics display
│   ├── efs.php                    # EFS shared storage interface & test suite
│   ├── load.php                   # CPU stress generator for Auto Scaling test
│   ├── index.php                  # Main dashboard portal
│   ├── menu.php                   # Global navigation bar component
│   ├── rds.php                    # RDS database configuration & viewer
│   ├── rds-config.php             # RDS credentials setup form
│   ├── rds-read-data.php          # Contact data management interface
│   ├── rds-write-config.php       # RDS connection handler & schema installer
│   └── style.css                  # Custom styling overrides
├── enable-httpd-service.txt        # Root setup script alias
├── rds-main.txt                    # Root RDS reference template
├── setup-mount-efs.txt             # Root EFS setup script alias
├── setup-vpn.txt                   # Root VPN setup guide alias
├── userdata-bastion-host-ec2.txt   # Root Bastion UserData alias
└── userdata-websever-ec2.txt       # Root Web Server UserData alias
```

---

## Project Documentation & Reports

The project repository includes official reference PDFs located under the `docs/` folder:

- **[Requirements & Challenge Specification](docs/aws-challenge-2025-requirements.pdf)**: `docs/aws-challenge-2025-requirements.pdf` - Official problem statement and architecture requirements from UIT.
- **[Final Implementation Report](docs/aws-challenge-2025-report.pdf)**: `docs/aws-challenge-2025-report.pdf` - Comprehensive project report detailing VPC setup, Auto Scaling, EFS, RDS Multi-AZ, and VPN configurations.
- **[Certificate of Completion](docs/aws-challenge-2025-certificate.pdf)**: `docs/aws-challenge-2025-certificate.pdf` - Official course completion certificate.

---

## System Architecture

### Multi-VPC Network Architecture

1. **VPC Main (10.0.0.0/16)**: Production tier hosting internet-facing Application Load Balancers, Web Auto Scaling Group in private subnets, Multi-AZ MySQL RDS, and shared EFS storage.
2. **VPC Branch (10.1.0.0/16)**: Auxiliary management environment hosting secondary Web and RDS instances, connected via VPC Peering.
3. **VPC On-Premise (10.2.0.0/16)**: Simulated corporate datacenter running a StrongSwan IPSec Customer Gateway for hybrid network traffic.

### Storage & Database Architecture

- **Amazon RDS Multi-AZ**: Synchronous database replication between Availability Zones us-east-1a (Primary) and us-east-1b (Standby) with automatic failover capabilities.
- **Amazon EFS**: NFSv4 shared storage accessible across all Availability Zones, enabling synchronized file sharing between Auto Scaling EC2 instances.

---

## Deployment & Setup Guide

### 1. Web Server EC2 Setup (UserData)

To automatically provision Apache, PHP, and the application on an Amazon Linux 2023 instance, provide `scripts/userdata-websever-ec2.sh` (or `userdata-websever-ec2.txt`) during EC2 launch:

```bash
#!/bin/bash
dnf update -y
dnf install -y httpd wget php-fpm php-mysqli php-json php php-devel mariadb105-server git

systemctl enable httpd
systemctl start httpd

cd /var/www/html
git clone https://github.com/phuocan803/awschallenge2025.git /tmp/awschallenge
cp -r /tmp/awschallenge/websever-ec2/* /var/www/html/
rm -rf /tmp/awschallenge

chown -R apache:apache /var/www/html
chmod 666 /var/www/html/rds.conf.php
```

### 2. Mounting Amazon EFS Storage

Execute `scripts/setup-mount-efs.sh` on web server instances to mount shared storage at `/mnt/efs`:

```bash
sudo yum install -y amazon-efs-utils
sudo mkdir -p /mnt/efs
sudo chmod 777 /mnt/efs

EFS_ID="fs-05e7f55f7dd5a742a"
sudo mount -t efs -o tls ${EFS_ID}:/ /mnt/efs

# Configure automatic mount on system startup
echo "${EFS_ID}:/ /mnt/efs efs defaults,_netdev 0 0" | sudo tee -a /etc/fstab
```

### 3. Database Initial Setup (RDS)

1. Open the application dashboard in your web browser.
2. Navigate to **RDS Database**.
3. Input your RDS endpoint (`lab-db.xxxxxx.us-east-1.rds.amazonaws.com`), database name (`lab`), username (`main`), and password (`lab-password`).
4. Click **Connect & Initialize Schema**. The application automatically initializes the database tables using `sql/customer-information-uitiot.sql` and saves credentials to `rds.conf.php`.

### 4. Site-to-Site VPN Configuration (StrongSwan)

Configure the On-Premise IPSec gateway using `scripts/setup-vpn.sh`:

1. Install StrongSwan and enable IP forwarding in `/etc/sysctl.conf`:
   ```text
   net.ipv4.ip_forward = 1
   net.ipv4.conf.all.accept_redirects = 0
   net.ipv4.conf.all.send_redirects = 0
   ```
2. Configure IPsec connection in `/etc/ipsec.conf`:
   ```text
   conn Tunnel1
       authby=secret
       auto=start
       left=%defaultroute
       leftid=54.244.74.92
       right=18.232.40.85
       type=tunnel
       ikelifetime=8h
       keylife=1h
       esp=aes128-sha1-modp1024
       ike=aes128-sha1-modp1024
       keyingtries=%forever
       keyexchange=ike
       leftsubnet=10.2.0.0/16
       rightsubnet=10.1.0.0/16
   ```
3. Set the pre-shared key in `/etc/ipsec.secrets` and start the service:
   ```bash
   sudo ipsec restart
   sudo ipsec statusall
   ```

---

## Testing & Verification

1. **Check IP**: Access `/checkip.php` to verify private instance routing and load balancing distribution.
2. **EC2 Metadata**: Access `/ec2.php` to inspect instance IDs and availability zones via IMDSv2.
3. **EFS Shared Storage**: Access `/efs.php` to submit shared notes and verify file synchronization across instances.
4. **Auto Scaling Load Test**: Access `/load.php` to trigger CPU load and test CloudWatch scaling alarms.
5. **RDS Multi-AZ**: Access `/rds.php` to create, edit, and delete contact entries in the MySQL cluster.
