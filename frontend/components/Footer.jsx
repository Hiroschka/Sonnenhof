import React from 'react';
import styles from './Footer.module.css';

export default function Footer() {
  const currentYear = new Date().getFullYear();

  return (
    <footer className={styles.footer}>
      <div className="container">
        <div className={styles.footerContent}>
          <div className={styles.footerSection}>
            <h3>Kontakt</h3>
            <p>Sonnenhof</p>
            <p>Ebersbach</p>
            <p>Phone: +49 1234 567890</p>
            <p>Email: info@sonnenhof.de</p>
          </div>
          
          <div className={styles.footerSection}>
            <h3>Links</h3>
            <ul>
              <li><a href="/">Startseite</a></li>
              <li><a href="/blog">Blog</a></li>
              <li><a href="#kontakt">Kontakt</a></li>
            </ul>
          </div>

          <div className={styles.footerSection}>
            <h3>Social Media</h3>
            <ul>
              <li><a href="#">Facebook</a></li>
              <li><a href="#">Instagram</a></li>
              <li><a href="#">Twitter</a></li>
            </ul>
          </div>
        </div>

        <div className={styles.footerBottom}>
          <p>&copy; {currentYear} Sonnenhof Reittherapie. All rights reserved.</p>
        </div>
      </div>
    </footer>
  );
}
