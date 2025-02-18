# AWS Challenge 2025

## 📋 Project Description

**AWS Challenge 2025** is a hands-on project building a hybrid cloud solution for **UiTiOt Communications Company**. The project is designed as a real-world challenge within the AWS Cloud Training 2025 course, helping students solve actual enterprise problems.

### 🏯 Problem Context

**UiTiOt's Current Challenges:**

- **On-premises infrastructure** cannot handle increasing user traffic
- **Difficult to scale** when demand increases, requiring manual expansion
- **High hardware investment costs**, lack of flexible resource management
- **High risk** during incidents, no automatic failover
- **Lack of monitoring mechanisms** and automated alerting

**Solution:** Migrate part of the system to **AWS Cloud** to create a **hybrid cloud** model with high availability, flexible scalability, and guaranteed data security.

### 🎯 Project Objectives

**Primary Goals:**

- 🌐 **Build hybrid cloud system** combining AWS Cloud and on-premises
- ⚡ **Optimize performance and availability** using EC2 Auto Scaling, ELB, RDS Multi-AZ, EFS
- 🔒 **Ensure data security** and disaster recovery capabilities
- 📊 **Automated monitoring and alerting** through CloudWatch and SNS
- 🛠️ **Create scalable and manageable model** for future growth

**Learning Objectives:**

- Design and deploy multi-tier architecture on AWS
- Practice with compute, storage, database, and networking services
- Configure security and monitoring for production environment
- Optimize costs and performance
- Establish hybrid cloud with VPN connection

## 📝 Requirements and Prerequisites

### Prerequisites

- **AWS Account**: Account with permissions to create EC2, RDS, VPC, EFS
- **AWS CLI**: Version 2.x configured with appropriate IAM permissions
- **Basic Knowledge**:
  - Linux system administration
  - Networking concepts (VPC, Subnets, Routing)
  - Database fundamentals (MySQL/MariaDB)
  - Web development (PHP, HTML, CSS)

### Technical Specifications

| Component | Specification | Configuration |
|-----------|---------------|---------------|
| **VPC Main (AZ-1a)** | Public: 10.0.0.0/24, Private: 10.0.1.0/24 | NAT Gateway, Web+RDS+EFS |
| **VPC Main (AZ-1b)** | Public: 10.0.2.0/24, Private: 10.0.3.0/24 | Bastion Host, Auto Scaling Web+RDS+EFS |
| **VPC Branch** | Public: 10.1.0.0/24, Private: 10.1.1.0/24 | us-east-1c, Management environment |
| **VPC On-Premise** | 10.2.0.0/24 | Hybrid connectivity |
| **EC2 Web Servers** | t3.micro | Amazon Linux 2023, Apache 2.4, PHP 8.x |
| **EC2 Bastion Hosts** | t3.nano | SSH access, us-east-1b + us-east-1c |
| **RDS Multi-AZ** | db.t3.micro | MySQL 8.0, Primary (1a) + Standby (1b) |
| **EFS Cross-AZ** | Standard | Shared storage across all AZs |
| **ALB** | Application LB | Internet-facing, target Auto Scaling Group |
| **Auto Scaling Group** | 2-6 instances | Web servers in us-east-1b private subnet |
| **VPC Peering** | - | VPC Main ↔ VPC Branch connection |
| **VPN Site-to-Site** | IPSec | On-premise hybrid connectivity |

### Estimated Costs

> **Note**: Estimated costs for running lab 8-12 hours/day:
>
> - EC2 instances: ~$15-25/month
> - RDS Multi-AZ: ~$25-35/month  
> - EFS: ~$5-10/month
> - Data Transfer: ~$5-15/month
> - **Total**: ~$50-85/month

## 📁 Directory Structure

```text
awschallenge2025/
├── images/                 # Architecture diagrams and documentation images
├── websever-ec2/           # PHP web application source code
│   ├── css/               # Bootstrap CSS and custom styles
│   ├── js/                # JavaScript libraries (jQuery, Bootstrap)
│   ├── img/               # Images and logos
│   ├── fonts/             # Font icons (Glyphicons)
│   ├── sql/               # Database schema and sample data
│   └── *.php              # Main PHP files
├── userdata-websever-ec2.txt    # Web server initialization script
├── userdata-bastion-host-ec2.txt # Bastion host initialization script  
├── setup-mount-efs.txt     # EFS mounting script
├── setup-vpn.txt           # VPN connection configuration
├── rds-main.txt            # RDS connection information
└── enable-httpd-service.txt # Apache service enabling script
```

## 🏗️ System Architecture

### Architecture Overview

![AWS Challenge 2025 Architecture](images/aws-architecture-diagram.png)

#### System Design

**🏢 Multi-VPC Design:**

- **VPC Main** (10.0.0.0/24): Production environment with ALB, Auto Scaling, RDS Multi-AZ
- **VPC Branch** (10.1.0.0/24): Management environment with Bastion Host, Web Server 2  
- **VPC On-Premise** (10.2.0.0/24): Hybrid cloud connectivity with Firewall and Local Instance

**🔗 Network Connectivity:**

- **VPC Peering**: Secure connection between VPC Main ↔ VPC Branch
- **VPN Site-to-Site**: IPSec tunnel connecting to on-premise network
- **Internet Gateway**: Public access via Application Load Balancer

**📊 Monitoring & Management:**

- **CloudWatch**: Centralized monitoring for all EC2 instances  
- **SNS**: Automated notifications and alerting system
- **Admin Console**: Unified management interface

### Main Components

#### 1. VPC Main (us-east-1a/1b) - Production Environment

**us-east-1a (Availability Zone A):**

- **Public Subnet (10.0.0.0/24)**:
  - **NAT Gateway**: Internet access for private subnets
  
- **Private Subnet (10.0.1.0/24)**:
  - **Web Instance (EC2)**: Apache + PHP application server with dedicated Security Group
  - **RDS DB**: MySQL 8.0 database with dedicated Security Group
  - **Elastic File System (EFS)**: Shared storage

**us-east-1b (Availability Zone B):**

- **Public Subnet (10.0.2.0/24)**:
  - **Bastion Host (EC2)**: Secure SSH access point for private instances
  
- **Private Subnet (10.0.3.0/24)**:
  - **Web Instance (EC2)**: In Auto Scaling Group
  - **RDS DB**: Multi-AZ standby database
  - **Elastic File System (EFS)**: Cross-AZ shared storage

**Load Balancing:**

- **Application Load Balancer (ALB)**: Distributes traffic to Auto Scaling Group Web Instances

#### 2. VPC Branch (us-east-1c) - Management Environment

**Public Subnet (10.1.0.0/24)**:

- **Bastion Host**: Secure SSH access point
- **Web Server 2**: Additional web server instance

**Private Subnet (10.1.1.0/24)**:

- **RDS DB**: Additional database instance  
- **Elastic File System (EFS)**: Shared storage

**VPC Peering Connection**: Connection to VPC Main

#### 3. VPC On-Premise (10.2.0.0/24) - Hybrid Cloud

**On-Premise Components:**

- **Firewall**: Network security appliance
- **Local Instance**: On-premise servers
- **All EC2**: Hybrid compute resources

#### 4. Network Connectivity

**VPC Peering:**

- Connects VPC Main ↔ VPC Branch
- Enables cross-VPC communication
- Private network routing between regions

**VPN Site-to-Site:**

- IPSec tunnel to on-premise network
- StrongSwan VPN gateway
- Hybrid cloud connectivity

#### 5. Monitoring & Management Layer

**Centralized Monitoring:**

- **All EC2 Instances**: Comprehensive instance monitoring
- **CloudWatch**: Metrics collection and analysis
- **SNS**: Automated notifications and alerts
- **Admin Management**: Centralized administration console

## 🌐 Network Topology Summary

### VPC & Subnet Layout

| VPC | CIDR | Region/AZ | Purpose | Components |
|-----|------|-----------|---------|------------|
| **VPC Main** | us-east-1a: 10.0.0.0/24 (pub) + 10.0.1.0/24 (pri) | us-east-1a | Production AZ-A | NAT Gateway, Web+RDS+EFS |
| **VPC Main** | us-east-1b: 10.0.2.0/24 (pub) + 10.0.3.0/24 (pri) | us-east-1b | Production AZ-B | Bastion Host, Web+RDS+EFS (Auto Scaling) |
| **VPC Branch** | 10.1.0.0/24 (pub) + 10.1.1.0/24 (pri) | us-east-1c | Management | Bastion Host, Web Server 2, RDS, EFS |
| **VPC On-Premise** | 10.2.0.0/24 | Hybrid | Enterprise | Firewall, Local Instance, EC2 |

### Connectivity Matrix

```text
┌─────────────────┬─────────────┬─────────────┬─────────────────┐
│ From \ To       │ VPC Main    │ VPC Branch  │ VPC On-Premise  │
├─────────────────┼─────────────┼─────────────┼─────────────────┤
│ VPC Main        │ ✅ Native   │ ✅ Peering  │ ✅ VPN S2S      │
│ VPC Branch      │ ✅ Peering  │ ✅ Native   │ ✅ VPN S2S      │  
│ VPC On-Premise  │ ✅ VPN S2S  │ ✅ VPN S2S  │ ✅ Native       │
│ Internet        │ ✅ IGW      │ ✅ IGW      │ ❌ Private      │
└─────────────────┴─────────────┴─────────────┴─────────────────┘
```

### Security Boundaries

- **Public Access**: Internet → ALB (VPC Main) only  
- **Management Access**: Internet → Bastion Host (VPC Branch)
- **Cross-VPC**: Controlled via Security Groups + NACLs
- **Hybrid Access**: Encrypted VPN tunnel to on-premise
- **Database Access**: Private subnets only, no direct internet access

## 🚀 Deployment Details

### 🏢 Overall Solution

**3-VPC Architecture:**

- **VPC-Main** (us-east-1a/1b): Serves customers with main web system
- **VPC-Branch** (us-east-1c): Serves Dev/Admin team with auxiliary Web Server
- **VPC-On-Premise**: Simulates internal infrastructure, connected via VPN site-to-site

### 🏗️ System Layers

#### Network Layer

- Create separate VPCs for each environment
- Connect VPCs via VPC Peering and VPN site-to-site
- Public Subnet (ALB, NAT Gateway, Bastion) + Private Subnet (Web, DB, EFS)

#### Compute Layer  

- EC2 Auto Scaling Group automatically scales based on actual load
- Application Load Balancer distributes traffic, improving performance

#### Database Layer

- Amazon RDS Multi-AZ ensures high availability
- Recovery capability when one AZ encounters issues

#### Storage Layer

- Amazon EFS: Shared file storage, mountable from multiple EC2s across different AZs
- Automatically scales capacity, not bound to a single instance

#### Monitoring & Notification

- CloudWatch monitors CPU, RAM, network traffic
- SNS sends automatic alerts to admins during incidents

### 🚀 Features and Demos

### 🌐 Web Application Features

The application provides demo and monitoring functions:

- **🎯 Check IP**: Display IP address information (public/private) of EC2 instance
- **📊 EC2 Metadata**: Retrieve and display EC2 instance metadata
- **⚡ Load Testing**: Tools to check performance and create synthetic load
- **💾 RDS Integration**: Demo connection, read/write data with Amazon RDS
- **📁 EFS Management**: Demo shared file storage and file operations

### 📊 Monitoring & Analytics

- **System Metrics**: CPU, Memory, Network utilization
- **Application Performance**: Response time, throughput
- **Database Performance**: Connection pool, query performance
- **Storage Metrics**: EFS throughput, I/O operations

### 🎯 Learning Objectives Demo

- **High Availability**: Failover testing between AZs
- **Scalability**: Auto scaling demonstration
- **Security**: Network isolation and access control
- **Cost Optimization**: Resource utilization analysis

## 🛠️ Installation and Deployment

### 1. Infrastructure Deployment

#### Web Server EC2

```bash
# Install Apache, PHP and dependencies
dnf update -y
dnf install -y httpd wget php-fpm php-mysqli php-json php php-devel
dnf install -y mariadb105-server

# Clone source code from repository
git clone https://github.com/phuocan803/aws-challenge-2025.git /tmp/awschallenge 
cp -r /tmp/awschallenge/websever-ec2/* /var/www/html/

# Start Apache
systemctl enable httpd
systemctl start httpd
```

#### Bastion Host EC2

```bash
# Install AWS CLI v2
curl "https://awscli.amazonaws.com/awscli-exe-linux-x86_64.zip" -o "awscliv2.zip"
unzip awscliv2.zip
./aws/install
```

#### EFS Mount

```bash
# Install EFS utilities
yum install -y amazon-efs-utils telnet

# Mount EFS filesystem
mkdir -p /mnt/efs
mount -t efs -o tls fs-05e7f55f7dd5a742a:/ /mnt/efs

# Add to fstab for automatic mount on boot
echo "fs-05e7f55f7dd5a742a:/ /mnt/efs efs defaults,_netdev 0 0" >> /etc/fstab
```

### 2. Database Configuration

#### RDS Configuration

- **Endpoint**: `lab-db.ckhh8zhaxz31.us-east-1.rds.amazonaws.com`
- **Database**: `lab`
- **Username**: `main`
- **Password**: `lab-password`

#### Database Schema

```sql
CREATE TABLE address (
    id INT(4) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    lastname VARCHAR(30),
    firstname VARCHAR(30), 
    phone VARCHAR(30),
    email VARCHAR(30)
);

INSERT INTO address (lastname, firstname, phone, email) VALUES 
    ("Johnson", "Roberto", "123-456-7890", "robertoj@someaddress.com"),
    ("Doe", "Jane", "010-110-1101", "janed@someotheraddress.org");
```

### 3. VPN Connection Configuration

#### StrongSwan Installation

```bash
# Install dependencies
dnf install -y gcc gmp gmp-devel libpcap-devel libcurl-devel libcap-ng-devel pam-devel openssl-devel flex bison make wget tar

# Download and build StrongSwan
wget https://download.strongswan.org/strongswan-5.9.11.tar.gz
tar xzf strongswan-5.9.11.tar.gz
cd strongswan-5.9.11
./configure --prefix=/usr --sysconfdir=/etc
make -j$(nproc)
make install
```

#### IPSec Configuration

```bash
# Configure IP forwarding
sysctl -w net.ipv4.ip_forward=1
sysctl -w net.ipv4.conf.all.accept_redirects=0
sysctl -w net.ipv4.conf.all.send_redirects=0
```

## 🔧 Configuration

### Database Connection

Edit file `websever-ec2/rds.conf.php`:

```php
<?php 
$RDS_URL = "lab-db.ckhh8zhaxz31.us-east-1.rds.amazonaws.com";
$RDS_DB = "lab";
$RDS_user = "main";
$RDS_pwd = "lab-password";
?>
```

### Security Groups

- **Web Tier**: HTTP (80), HTTPS (443)
- **Database Tier**: MySQL (3306) - from web servers only
- **Bastion Host**: SSH (22)
- **EFS**: NFS (2049)

## 📊 Monitoring and Logging

### CloudWatch Metrics

- **EC2 Metrics**: CPU Utilization, Network I/O, Status Checks
- **RDS Metrics**: DatabaseConnections, ReadLatency, WriteLatency
- **EFS Metrics**: ClientConnections, DataReadIOBytes, TotalIOTime
- **Custom Metrics**: Application response time, user sessions

### Logging Strategy

- **System Logs**: `/var/log/messages`, `/var/log/httpd/`
- **Application Logs**: `/var/www/html/logs/`
- **Database Logs**: RDS error logs, slow query logs
- **VPN Logs**: StrongSwan connection logs

### Alerting

- CPU Utilization > 80% for 5 minutes
- RDS Connection count > threshold
- EFS Mount failures
- VPN Connection status changes

## 🔒 Security

### Network Security

**Multi-VPC Architecture:**

- **VPC Main Isolation**: Production environment (10.0.0.0/24)
- **VPC Branch Isolation**: Management environment (10.1.0.0/24)  
- **VPC On-Premise**: Hybrid cloud integration (10.2.0.0/24)
- **VPC Peering**: Secure cross-VPC communication
- **Network Segmentation**: Public/private subnet segregation

**Security Groups Configuration:**

- **Web-SG (VPC Main)**: Port 80, 443 from ALB
- **ALB-SG**: Port 80, 443 from Internet
- **DB-SG**: Port 3306 from Web-SG only
- **Bastion-SG (VPC Branch)**: Port 22 from specific IP ranges
- **EFS-SG**: Port 2049 from Web instances
- **Management-SG**: Internal communication for VPC Branch

**Network ACLs:**

- Default deny all with explicit allow rules
- Separate NACLs for each subnet tier
- Cross-VPC traffic restrictions

### Access Control

- **IAM Roles**: EC2 instances with least privilege policies
- **Bastion Host**: Centralized SSH access point
- **Key Management**: AWS Systems Manager Session Manager
- **Database**: Master user with limited privileges

### Data Protection

- **Encryption at Rest**: EFS, EBS, RDS storage encryption
- **Encryption in Transit**: TLS for web traffic, encrypted EFS mounts
- **Backup Strategy**: RDS automated backups, EFS backup vault
- **Secrets Management**: AWS Systems Manager Parameter Store

## ⚡ Load Testing and Performance

### Load Testing Tools

Application integrates load testing tools to:

- **CPU Stress Test**: Generate artificial CPU load
- **Memory Usage Test**: Check memory utilization patterns  
- **Database Connection Test**: Test connection pooling and query performance
- **Network Throughput**: Measure network I/O

### Auto Scaling Configuration

```bash
# Auto Scaling Policies
aws autoscaling put-scaling-policy \
    --auto-scaling-group-name web-asg \
    --policy-name scale-up-policy \
    --scaling-adjustment 1 \
    --adjustment-type ChangeInCapacity

# CloudWatch Alarms
aws cloudwatch put-metric-alarm \
    --alarm-name cpu-high \
    --alarm-description "Scale up on high CPU" \
    --metric-name CPUUtilization \
    --namespace AWS/EC2 \
    --statistic Average \
    --period 300 \
    --threshold 70.0 \
    --comparison-operator GreaterThanThreshold
```

## 🔧 Troubleshooting

### Common Issues

#### 1. Web Server Connection Issues

```bash
# Check Apache status
sudo systemctl status httpd

# Check Security Group rules
aws ec2 describe-security-groups --group-ids sg-xxxxxxxx

# Test connectivity
curl -I http://your-alb-dns-name/
```

#### 2. Database Connection Failures

```bash
# Test RDS connectivity from web server
telnet lab-db.ckhh8zhaxz31.us-east-1.rds.amazonaws.com 3306

# Check RDS parameter group
aws rds describe-db-parameters --db-parameter-group-name default.mysql8.0
```

#### 3. EFS Mount Issues

```bash
# Check EFS mount
sudo mount | grep efs

# Test EFS connectivity
aws efs describe-file-systems --file-system-id fs-05e7f55f7dd5a742a

# Manual mount with debug
sudo mount -t efs -o tls,_netdev fs-05e7f55f7dd5a742a:/ /mnt/efs
```

#### 4. VPC Peering Connection Issues

```bash
# Check VPC Peering status
aws ec2 describe-vpc-peering-connections

# Check Route Tables
aws ec2 describe-route-tables --filters "Name=vpc-id,Values=vpc-xxxxxxxx"

# Test connectivity between VPCs
ping 10.1.0.x  # From VPC Main to VPC Branch
ping 10.0.0.x  # From VPC Branch to VPC Main

# Check Security Group rules for cross-VPC
aws ec2 describe-security-groups --filters "Name=group-name,Values=cross-vpc-sg"
```

#### 5. Multi-VPC Networking Issues

```bash
# Check DNS resolution across VPCs
nslookup internal-hostname.vpc-branch.local

# Verify VPC Peering route propagation  
aws ec2 describe-route-tables --route-table-ids rtb-xxxxxxxx

# Test ALB health checks across AZs
aws elbv2 describe-target-health --target-group-arn arn:aws:elasticloadbalancing:...

# Check NAT Gateway routing
aws ec2 describe-nat-gateways --filter "Name=vpc-id,Values=vpc-xxxxxxxx"
```

### Performance Optimization

- **Web Server**: Apache MaxRequestWorkers tuning
- **Database**: Query optimization, index tuning
- **EFS**: General Purpose vs Max I/O performance modes
- **Network**: Placement groups for low latency

## ❓ FAQ

**Q: Why can't I access the web application?**  
A: Check Security Groups, NACL rules, and Route Tables. Ensure Internet Gateway is attached to VPC.

**Q: RDS connection timeout?**  
A: Confirm web servers and RDS are in the same DB Subnet Group. Check Security Group rules for port 3306.

**Q: EFS mount is slow?**  
A: Use EFS mount helper and enable encryption in transit. Check network performance.

**Q: VPN not connecting?**  
A: Verify pre-shared key, IP addresses, and routing configuration in ipsec.conf.

**Q: Costs too high?**  
A: Use t3.nano for bastion host, shut down RDS when not in use, and use scheduled scaling.

## 📈 Project Evaluation

### ✅ Advantages

- **📈 Flexible scalability**: Auto Scaling automatically adjusts EC2 based on load
- **⚙️ High availability**: RDS Multi-AZ and Load Balancer minimize downtime
- **🔒 Good security**: VPC, Security Groups, and Bastion Host control access
- **🛠️ Easy management**: EFS provides centralized storage, CloudWatch supports monitoring
- **🌐 Hybrid connectivity**: VPN creates foundation for integrating on-premises with AWS

### ⚠️ Challenges

- **🔧 VPN site-to-site configuration is complex**, difficult to troubleshoot errors
- **⚙️ Some steps require many manual operations** (creating AMI, mounting EFS)
- **💰 Costs may increase** if scaling to large size
- **🔍 VPN not fully operational** (Down status)

### 💡 Improvement Suggestions

- **🎆 Upgrade to Transit Gateway** when system has more VPCs
- **🧩 Infrastructure as Code (IaC)** like Terraform/CloudFormation to automate deployment
- **🚨 Activate CloudWatch Alarms + SNS** for close monitoring
- **💾 Add automated backup mechanism** for RDS and EFS
- **🔐 SSL/TLS certificates** for transmission channel security

## 📝 Notes and Limitations

### Current Status

- ✅ **Web Tier**: Complete - Apache, PHP, Bootstrap UI
- ✅ **Database Tier**: Complete - RDS MySQL Multi-AZ
- ⚙️ **EFS Integration**: Developing - Basic mount complete
- ✅ **VPN Connection**: Complete - StrongSwan IPSec tunnel
- ⚙️ **Auto Scaling**: Developing - Manual scaling scripts ready
- ⚙️ **Monitoring**: Developing - Basic CloudWatch integration

### Known Limitations

- EFS web interface not yet complete ("No idea =)))" placeholder)
- Load balancer health checks need fine-tuning
- CloudWatch dashboard not automatically created
- SSL/TLS certificates not configured

### Compatibility

- **OS**: Amazon Linux 2023, CentOS 8+, Ubuntu 20.04+
- **PHP**: Version 8.0+ (tested with 8.1)
- **MySQL**: Version 8.0+
- **Apache**: Version 2.4+
- **AWS CLI**: Version 2.x required

## 🏁 Conclusion

The deployment of **hybrid cloud system on AWS** has successfully addressed the limitations of traditional on-premises infrastructure. The **AWS Challenge 2025** project has demonstrated feasibility in:

### ✅ **Achievements:**

- 🎯 **Ensuring high performance and availability** with RDS Multi-AZ and ALB
- 📈 **Enabling flexible scaling on demand** with Auto Scaling Group
- 🔐 **Maintaining good security and management** with VPC and Security Groups  
- 🔗 **Creating hybrid cloud foundation** connecting AWS and on-premises
- 📊 **Automated monitoring** with CloudWatch and SNS

### 🚀 **Value Delivered:**

- **For UiTiOt**: Practical solution for infrastructure modernization
- **For students**: Hands-on experience with enterprise architecture
- **For community**: Reference model for hybrid cloud migration

### 🔮 **Future:**

Despite some challenges like incomplete VPN configuration, this solution provides a **solid foundation** for UiTiOt to continue expanding and developing digital transformation services in the future.

**📚 Main References:**

- [GitHub Repository](https://github.com/phuocan803/aws-challenge-2025)
- AWS Academy Cloud Foundations
- Hoanglinhdigital – AWS Cloud for Beginner  
- AWS Official Documentation

## 🤝 Contributing

1. Fork the repository
2. Create feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit changes (`git commit -m 'Add some AmazingFeature'`)
4. Push branch (`git push origin feature/AmazingFeature`)
5. Create Pull Request

## 📧 Contact

- **Repository**: [aws-challenge-2025](https://github.com/phuocan803/aws-challenge-2025)
- **Owner**: [@phuocan803](https://github.com/phuocan803)

---

**AWS Challenge 2025 Project from AWS Cloud Training 2025 Course**
