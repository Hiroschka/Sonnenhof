import React from 'react';
import Layout from '../components/Layout';
import ContactForm from '../components/ContactForm';
import { services, testimonials } from '../lib/demo-data';
import styles from '../styles/home.module.css';

export default function Home() {
  return (
    <Layout>
      {/* Hero Section */}
      <section className={styles.hero}>
        <div className="container">
          <h1>Reittherapie in Ebersbach</h1>
          <p className={styles.heroSubtitle}>Vertrauen stärken. Entwicklung fördern.</p>
          <p className={styles.heroDescription}>
            Individuelle Förderung für Kinder, Jugendliche und Erwachsene – mit Herz und Erfahrung.
          </p>
          <div className={styles.heroCTA}>
            <button className={styles.primaryBtn}>Termin anfragen</button>
            <button className={styles.secondaryBtn}>Mehr erfahren</button>
          </div>
          <div className={styles.heroFeatures}>
            <div className={styles.feature}>✓ Individuell</div>
            <div className={styles.feature}>✓ Einfühlsam</div>
            <div className={styles.feature}>✓ Professionell</div>
          </div>
        </div>
      </section>

      {/* Services Section */}
      <section id="leistungen" className={styles.servicesSection}>
        <div className="container">
          <h2>Unsere Leistungen</h2>
          <div className={styles.servicesGrid}>
            {services.map((service) => (
              <div key={service._id} className={styles.serviceCard}>
                <div className={styles.serviceIcon}>🐴</div>
                <h3>{service.title}</h3>
                <p>{service.description}</p>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* Für wen Section */}
      <section id="fur-wen" className={styles.forWhomSection}>
        <div className="container">
          <h2>Für wen ist Reittherapie geeignet?</h2>
          <div className={styles.forWhomContent}>
            <div className={styles.forWhomText}>
              <p>Reittherapie kann bei verschiedenen Herausforderungen unterstützen:</p>
              <ul>
                <li>Kinder mit Entwicklungsverzögerungen</li>
                <li>ADHS / Autismus</li>
                <li>Angst- oder emotionale Belastungen</li>
                <li>Erwachsene mit Erkrankungen</li>
              </ul>
              <button className={styles.primaryBtn}>Unverbindlich beraten lassen</button>
            </div>
            <div className={styles.forWhomImage}>
              <img src="https://via.placeholder.com/400x300" alt="Reittherapie" />
            </div>
          </div>
        </div>
      </section>

      {/* Process Section */}
      <section id="ablauf" className={styles.processSection}>
        <div className="container">
          <h2>So läuft es bei uns ab</h2>
          <div className={styles.processSteps}>
            <div className={styles.step}>
              <div className={styles.stepNumber}>1</div>
              <h3>Erstkontakt</h3>
              <p>Kontakt Telefonisch oder per E-Mail legen.</p>
            </div>
            <div className={styles.stepArrow}>→</div>
            <div className={styles.step}>
              <div className={styles.stepNumber}>2</div>
              <h3>Kennenlernen</h3>
              <p>Herz, Pflegung bei ersten Platz und Vorbereitung.</p>
            </div>
            <div className={styles.stepArrow}>→</div>
            <div className={styles.step}>
              <div className={styles.stepNumber}>3</div>
              <h3>Therapie</h3>
              <p>Individuelle Behandlung Therapeut:innen mit Herz.</p>
            </div>
            <div className={styles.stepArrow}>→</div>
            <div className={styles.step}>
              <div className={styles.stepNumber}>4</div>
              <h3>Entwicklung</h3>
              <p>Erfolgreiche und Ihren Weg verlaufen.</p>
            </div>
          </div>
        </div>
      </section>

      {/* Testimonials Section */}
      {testimonials.length > 0 && (
        <section className={styles.testimonialsSection}>
          <div className="container">
            <h2>Was Klienten sagen</h2>
            <div className={styles.testimonialsGrid}>
              {testimonials.map((testimonial) => (
                <div key={testimonial._id} className={styles.testimonialCard}>
                  <p className={styles.testimonialText}>"{testimonial.content}"</p>
                  <p className={styles.testimonialAuthor}>— {testimonial.name}</p>
                  {testimonial.role && <p className={styles.testimonialRole}>{testimonial.role}</p>}
                </div>
              ))}
            </div>
          </div>
        </section>
      )}

      {/* CTA Section */}
      <section className={styles.ctaSection}>
        <div className="container">
          <h2>Möchten Sie mehr erfahren oder einen Termin vereinbaren?</h2>
          <p>Wir freuen uns auf Ihre Anfrage und helfen Ihnen gerne weiter.</p>
          <button className={styles.primaryBtn}>Jetzt Termin anfragen</button>
        </div>
      </section>

      {/* Contact Section */}
      <section id="kontakt" className={styles.contactSection}>
        <div className="container">
          <div className={styles.contactGrid}>
            <div className={styles.contactInfo}>
              <h2>Kontakt</h2>
              <p>📍 Sonnenhof</p>
              <p>📍 Ebersbach an der Fils</p>
              <p>📞 +49 (0) 7162 21922</p>
              <p>📧 info@sonnenhof-ebersbach.de</p>
            </div>
            <div className={styles.contactFormContainer}>
              <ContactForm />
            </div>
          </div>
        </div>
      </section>
    </Layout>
  );
}
