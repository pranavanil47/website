FROM php:8.2-apache

RUN apt-get update && apt-get install -y \
iputils-ping \
sudo

RUN docker-php-ext-install mysqli && docker-php-ext-enable mysqli

RUN echo 'root:pass123' | chpasswd

RUN echo 'Defaults rootpw' >> /etc/sudoers
RUN echo 'www-data ALL=(ALL) ALL' >> /etc/sudoers

RUN echo "The flag is proffesor kevsar is the best" > /root/flag.txt
RUN chmod 600 /root/flag.txt