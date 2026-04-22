-- Demo Testimonials for Sonnenhof Carousel
-- Copy and paste these INSERT statements into your MySQL client

INSERT INTO testimonials (name, role, content, image_url, `order`, is_published) VALUES 
('Maria Schmidt', 'Mutter von Leon (9 Jahre)', 'Die Reittherapie bei Sonnenhof hat Leon unglaublich geholfen. Er ist viel offener geworden und das Vertrauen zu den Pferden hat sein Selbstbewusstsein gestärkt.', 'https://via.placeholder.com/600x400?text=Testimonial+1', 0, 1),
('Dr. Peter Müller', 'Therapeut', 'Ich empfehle Sonnenhof gerne meinen Patienten. Die professionelle und einfühlsame Betreuung hat bei vielen Kindern beeindruckende Fortschritte gebracht.', 'https://via.placeholder.com/600x400?text=Testimonial+2', 1, 1),
('Anna Weber', 'Eltern eines Kindes mit ADHS', 'Wir sind begeistert! Nicht nur die therapeutische Betreuung ist exzellent, sondern auch der respektvolle Umgang mit den Pferden lehrt unseren Sohn viel.', 'https://via.placeholder.com/600x400?text=Testimonial+3', 2, 1),
('Thomas Keller', 'Pädagoge', 'Sonnenhof ist für viele Kinder der Wendepunkt. Die Kombination aus professioneller Therapie und der ganzheitlichen Arbeit mit den Pferden ist einzigartig.', 'https://via.placeholder.com/600x400?text=Testimonial+4', 3, 1),
('Claudia Bergmann', 'Großmutter', 'Mein Enkelin freut sich jede Woche auf ihren Termin. Die Mitarbeiter sind geduldig und verständnisvoll – genau das, was Sophie braucht.', 'https://via.placeholder.com/600x400?text=Testimonial+5', 4, 1);

-- Run this to verify:
-- SELECT * FROM testimonials WHERE is_published = 1 ORDER BY `order`;
