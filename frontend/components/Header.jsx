import React, { useState } from 'react';
import Link from 'next/link';
import { siteSettings } from '../lib/demo-data';
import styles from './Header.module.css';

export default function Header() {
  const [isMenuOpen, setIsMenuOpen] = useState(false);

  return (
    <header className={styles.header}>
      <div className="container">
        <div className={styles.headerContent}>
          <Link href="/" className={styles.logo}>
            {siteSettings?.siteName || 'Sonnenhof Reittherapie'}
          </Link>
          
          <nav className={styles.nav}>
            <Link href="/">Startseite</Link>
            <Link href="/#leistungen">Leistungen</Link>
            <Link href="/#fur-wen">Für wen?</Link>
            <Link href="/#ablauf">Ablauf</Link>
            <Link href="/blog">Blog</Link>
            <Link href="/#kontakt">Kontakt</Link>
          </nav>

          <button className={styles.menuToggle} onClick={() => setIsMenuOpen(!isMenuOpen)}>
            ☰
          </button>
        </div>
      </div>
    </header>
  );
}
