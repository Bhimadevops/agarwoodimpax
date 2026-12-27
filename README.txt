AGARWOOD IMPEX - WEBSITE + ADMIN PANEL
======================================

UPLOAD CHESE STEPS (cPanel)
1. cPanel > File Manager > public_html (leda subdomain folder) lo ee zip upload chesi "Extract" cheyandi.
   (index.php, admin/, install/, inc/, assets/ ... direct public_html lo undali.)
2. cPanel > "Select PHP Version" > PHP 8.1 (7.4+ kuda chalu). Extensions: pdo_mysql, gd, mbstring on undali.
3. cPanel > "MySQL Database Wizard": database + user create cheyandi, user ki ALL PRIVILEGES ivvandi.
4. Browser lo  https://yourdomain.com/install/  open cheyandi.
   - Database details ivvandi (host normally: localhost)
   - Admin username + strong password pettandi, notification email ivvandi
   - "Install" nokkandi -> website content automatic ga DB lo save avutundi.
5. https://yourdomain.com/admin/  lo login avvandi.
6. Install ayyaka /install folder delete cheyandi (already disabled avutundi, kani delete best).

ADMIN PANEL LO EMI MANAGE CHESTHARU
- Enquiries: website form nundi vachina messages, status (New/Replied/Closed), search, CSV export, email notification
- Team Members: add/edit/delete, photo upload, designation, order marchadam, hide/show
- Care Range (products), Oil Origins, Credentials: add/edit/delete/order
- Site Settings: company name, phone, email, address, registrations, SEO, logo, hero image
- Admin Users + My Account (password change)

TIPS
- SSL install ayyaka .htaccess lo "force https" lines uncomment cheyandi.
- Folders uploads/, data/ ki permission 755 (write avvali). inc/config.php installer create chestundi.
- Emails spam ki velthe cPanel > Email Deliverability lo SPF/DKIM fix cheyandi.
- Backup: cPanel Backup + database export regular ga theesukondi.
- Password marchipothe: inc/config.php delete chesi /install malli run cheyandi (index.php.disabled ni index.php ga rename cheyali).
