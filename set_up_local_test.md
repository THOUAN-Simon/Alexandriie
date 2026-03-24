# Alexandriie


## Mise en place du test en local
### Installation d'Apache2
```
sudo apt install apache2
```

### Edition de la configuration du serveur Apache2

aller dans `/etc/apache2`
éditez en SUPER UTILISATEUR apache2.conf

ajoutez cette ligne a la fin
```
ServerName localhost
```

aller dans `/etc/apache2/sites-available/`

Ajouter un fichier
```
alexandriie.conf
```
Ajouter ce contenu au fichier alexandriie.conf, 

remplacez [chemin vers mon fichier] par le chemin vers votre dossier du dépot 


!! ne mettez pas de / a la fin !! -> ce que j'ai fais : `/home/agryos/Documents/apache_serveurs/alexandriie/html`

```
<VirtualHost *:80>
    ServerName localhost

    ServerAdmin webmaster@localhost
    DocumentRoot [chemin vers mon fichier]

    <Directory [chemin vers mon fichier]>
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/localhost-error.log
    CustomLog ${APACHE_LOG_DIR}/localhost-access.log combined
</VirtualHost>
```


puis faites :
```
sudo apache2ctl configtest
```
pour vérifier le fichier de configuration !

Désactiver le virtualHost de base et activez le site : 
```
sudo a2dissite 000-default.conf
sudo a2ensite alexandriie.conf
```

C'est bon ! La configuration est prête !

### Mettre les bonnes permissions
Apache2 a besoin de certaine permissions lui d'atteindre votre dossier où est le serveur, voilà comment j'ai fait : 

```
sudo chmod o+x /home/agryos
sudo chmod o+x /home/agryos/Documents
sudo chmod o+x /home/agryos/Documents/apache_serveurs
sudo chmod o+x /home/agryos/Documents/apache_serveurs/alexandriie
```

Puis : 
```
sudo chmod -R o+rx /home/agryos/Documents/apache_serveurs/alexandriie/html
```

Je vous laisse adapter la commande a votre répertoire !

### Lancer le site

Rechargez la configuration. (pas besoin de start si le service est déjà lancé)
```
sudo systemctl start apache2
sudo systemctl reload apache2
```
Vous pouvez aller sur le site a l'adresse : 
```
http://localhost/
```
