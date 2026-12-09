-- Sample Events Data for IT Hub Marocain
-- Run this after schema.sql and schema_users.sql

USE ithub_marocain;

-- Insert Sample Events (20 events across different categories)
INSERT INTO events (title, description, event_date, location, category_id, image_url, price, max_capacity) VALUES

-- Cloud & DevOps Events (category_id = 1)
('Kubernetes Workshop 2027', 'Master container orchestration with hands-on Kubernetes deployment. Learn best practices for scaling microservices in production environments.', DATE_ADD(NOW(), INTERVAL 14 DAY), 'Casablanca Tech Park, Casablanca', 1, 'https://images.unsplash.com/photo-1667372393119-3d4c48d07fc9?w=800', 299.00, 80),
('AWS Cloud Architect Masterclass', 'Deep dive into AWS architecture patterns, serverless computing, and infrastructure as code with Terraform.', DATE_ADD(NOW(), INTERVAL 21 DAY), 'Rabat Innovation Center, Rabat', 1, 'https://images.unsplash.com/photo-1451187580459-43490279c0fa?w=800', 499.00, 60),
('DevOps Summit Morocco', 'Annual conference featuring CI/CD pipelines, GitOps, and modern deployment strategies. Network with industry leaders.', DATE_ADD(NOW(), INTERVAL 35 DAY), 'Marrakech Convention Center, Marrakech', 1, 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=800', 799.00, 200),

-- Cybersecurity Events (category_id = 2)
('Ethical Hacking Bootcamp', 'Intensive 3-day bootcamp covering penetration testing, vulnerability assessment, and security auditing techniques.', DATE_ADD(NOW(), INTERVAL 16 DAY), 'Tanger Tech Hub, Tanger', 2, 'https://images.unsplash.com/photo-1550751827-4bd374c3f58b?w=800', 899.00, 40),
('Cybersecurity Awareness Day', 'FREE event for businesses to learn about threat detection, incident response, and security best practices.', DATE_ADD(NOW(), INTERVAL 28 DAY), 'Fes Digital Center, Fes', 2, 'https://images.unsplash.com/photo-1563986768494-4dee2763ff3f?w=800', 0.00, 150),
('Zero Trust Architecture Workshop', 'Implement modern security frameworks with zero trust principles. Hands-on labs included.', DATE_ADD(NOW(), INTERVAL 42 DAY), 'Casablanca Cyber Campus, Casablanca', 2, 'https://images.unsplash.com/photo-1614064641938-3bbee52942c7?w=800', 599.00, 50),

-- Web Development Events (category_id = 3)
('React & Next.js Advanced Workshop', 'Build production-ready web applications with React 18, Next.js 14, and modern state management.', DATE_ADD(NOW(), INTERVAL 10 DAY), 'Agadir Tech Space, Agadir', 3, 'https://images.unsplash.com/photo-1633356122544-f134324a6cee?w=800', 399.00, 70),
('Full-Stack JavaScript Bootcamp', 'Complete MERN stack development: MongoDB, Express, React, Node.js. Build 3 real-world projects.', DATE_ADD(NOW(), INTERVAL 24 DAY), 'Rabat Code Academy, Rabat', 3, 'https://images.unsplash.com/photo-1627398242454-45a1465c2479?w=800', 1299.00, 45),
('Modern CSS & UI/UX Design', 'Master CSS Grid, Flexbox, animations, and responsive design. Create stunning user interfaces.', DATE_ADD(NOW(), INTERVAL 49 DAY), 'Casablanca Design Studio, Casablanca', 3, 'https://images.unsplash.com/photo-1507721999472-8ed4421c4af2?w=800', 249.00, 90),

-- AI & Machine Learning Events (category_id = 4)
('AI & Deep Learning Summit', 'Explore neural networks, computer vision, NLP, and generative AI. Featuring keynotes from Google AI researchers.', DATE_ADD(NOW(), INTERVAL 26 DAY), 'Casablanca AI Center, Casablanca', 4, 'https://images.unsplash.com/photo-1677442136019-21780ecad995?w=800', 999.00, 250),
('Machine Learning with Python', 'Hands-on workshop covering scikit-learn, TensorFlow, and PyTorch. Build predictive models from scratch.', DATE_ADD(NOW(), INTERVAL 33 DAY), 'Marrakech Data Lab, Marrakech', 4, 'https://images.unsplash.com/photo-1555255707-c07966088b7b?w=800', 699.00, 55),
('ChatGPT & LLM Applications', 'Build AI-powered applications using OpenAI APIs, LangChain, and vector databases. Real-world use cases.', DATE_ADD(NOW(), INTERVAL 40 DAY), 'Rabat Innovation Hub, Rabat', 4, 'https://images.unsplash.com/photo-1676277791608-ac5c30d8f6a8?w=800', 549.00, 100),

-- Data & Analytics Events (category_id = 5)
('Big Data Analytics Workshop', 'Process massive datasets with Apache Spark, Hadoop, and modern data pipelines. Industry case studies.', DATE_ADD(NOW(), INTERVAL 27 DAY), 'Casablanca Data Center, Casablanca', 5, 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=800', 799.00, 65),
('Power BI & Tableau Masterclass', 'Create interactive dashboards and data visualizations. Transform raw data into actionable insights.', DATE_ADD(NOW(), INTERVAL 37 DAY), 'Tanger Business School, Tanger', 5, 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=800', 449.00, 75),
('Data Science Career Fair', 'FREE networking event connecting data professionals with top Moroccan companies. Resume reviews included.', DATE_ADD(NOW(), INTERVAL 55 DAY), 'Rabat Tech Park, Rabat', 5, 'https://images.unsplash.com/photo-1591696205602-2f950c417cb9?w=800', 0.00, 300),

-- Networks & Telecom Events (category_id = 6)
('5G & Network Engineering', 'Explore next-generation networks, SDN, NFV, and 5G infrastructure. Hands-on Cisco labs.', DATE_ADD(NOW(), INTERVAL 43 DAY), 'Casablanca Telecom Institute, Casablanca', 6, 'https://images.unsplash.com/photo-1544197150-b99a580bb7a8?w=800', 599.00, 50),
('Network Security & Firewalls', 'Configure enterprise-grade firewalls, VPNs, and intrusion detection systems. Certification prep included.', DATE_ADD(NOW(), INTERVAL 62 DAY), 'Fes Network Academy, Fes', 6, 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=800', 699.00, 40),

-- Startups & Innovation Events (category_id = 7)
('Startup Pitch Competition 2027', 'Present your startup idea to investors and win up to 100,000 MAD in funding. Mentorship included.', DATE_ADD(NOW(), INTERVAL 50 DAY), 'Casablanca Startup Hub, Casablanca', 7, 'https://images.unsplash.com/photo-1559136555-9303baea8ebd?w=800', 0.00, 120),
('Tech Entrepreneurship Bootcamp', 'Learn how to launch and scale a tech startup. From MVP to market fit with successful founders.', DATE_ADD(NOW(), INTERVAL 70 DAY), 'Rabat Incubator, Rabat', 7, 'https://images.unsplash.com/photo-1556761175-b413da4baf72?w=800', 1499.00, 35),

-- Hackathons & Meetups Events (category_id = 8)
('Morocco AI Hackathon 48h', 'Build AI solutions for real-world problems. 50,000 MAD in prizes. FREE for students!', DATE_ADD(NOW(), INTERVAL 20 DAY), 'Casablanca Innovation Center, Casablanca', 8, 'https://images.unsplash.com/photo-1504384308090-c894fdcc538d?w=800', 0.00, 200),
('Monthly Developers Meetup', 'Casual networking event for developers. Lightning talks, code reviews, and pizza! All levels welcome.', DATE_ADD(NOW(), INTERVAL 30 DAY), 'Marrakech Tech Cafe, Marrakech', 8, 'https://images.unsplash.com/photo-1515187029135-18ee286d815b?w=800', 0.00, 80);

-- Anonymous sample registrations keep event statistics realistic without default user credentials.
INSERT INTO registrations (event_id, full_name, email, ticket_code) VALUES
(1, 'Ahmed Bennani', 'attendee1@example.test', 'TICKET-K8S-001'),
(1, 'Sara Idrissi', 'attendee2@example.test', 'TICKET-K8S-002'),
(3, 'Fatima El Amrani', 'attendee3@example.test', 'TICKET-DEVOPS-001'),
(5, 'Youssef Alaoui', 'attendee4@example.test', 'TICKET-CYBER-001'),
(10, 'Ahmed Bennani', 'attendee5@example.test', 'TICKET-AI-001'),
(20, 'Mehdi Tazi', 'attendee6@example.test', 'TICKET-MEETUP-001');
