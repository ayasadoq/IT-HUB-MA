-- Sample Events Data for IT Hub Marocain
-- Run this after schema.sql and schema_users.sql

USE ithub_marocain;

-- Insert Sample Events (20 events across different categories)
INSERT INTO events (title, description, event_date, location, category_id, image_url, price, max_capacity) VALUES

-- Cloud & DevOps Events (category_id = 1)
('Kubernetes Workshop 2024', 'Master container orchestration with hands-on Kubernetes deployment. Learn best practices for scaling microservices in production environments.', '2024-12-20 14:00:00', 'Casablanca Tech Park, Casablanca', 1, 'https://images.unsplash.com/photo-1667372393119-3d4c48d07fc9?w=800', 299.00, 80),
('AWS Cloud Architect Masterclass', 'Deep dive into AWS architecture patterns, serverless computing, and infrastructure as code with Terraform.', '2024-12-28 09:00:00', 'Rabat Innovation Center, Rabat', 1, 'https://images.unsplash.com/photo-1451187580459-43490279c0fa?w=800', 499.00, 60),
('DevOps Summit Morocco', 'Annual conference featuring CI/CD pipelines, GitOps, and modern deployment strategies. Network with industry leaders.', '2025-01-15 08:30:00', 'Marrakech Convention Center, Marrakech', 1, 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=800', 799.00, 200),

-- Cybersecurity Events (category_id = 2)
('Ethical Hacking Bootcamp', 'Intensive 3-day bootcamp covering penetration testing, vulnerability assessment, and security auditing techniques.', '2024-12-22 10:00:00', 'Tanger Tech Hub, Tanger', 2, 'https://images.unsplash.com/photo-1550751827-4bd374c3f58b?w=800', 899.00, 40),
('Cybersecurity Awareness Day', 'FREE event for businesses to learn about threat detection, incident response, and security best practices.', '2025-01-10 14:00:00', 'Fes Digital Center, Fes', 2, 'https://images.unsplash.com/photo-1563986768494-4dee2763ff3f?w=800', 0.00, 150),
('Zero Trust Architecture Workshop', 'Implement modern security frameworks with zero trust principles. Hands-on labs included.', '2025-01-25 09:00:00', 'Casablanca Cyber Campus, Casablanca', 2, 'https://images.unsplash.com/photo-1614064641938-3bbee52942c7?w=800', 599.00, 50),

-- Web Development Events (category_id = 3)
('React & Next.js Advanced Workshop', 'Build production-ready web applications with React 18, Next.js 14, and modern state management.', '2024-12-18 13:00:00', 'Agadir Tech Space, Agadir', 3, 'https://images.unsplash.com/photo-1633356122544-f134324a6cee?w=800', 399.00, 70),
('Full-Stack JavaScript Bootcamp', 'Complete MERN stack development: MongoDB, Express, React, Node.js. Build 3 real-world projects.', '2025-01-05 10:00:00', 'Rabat Code Academy, Rabat', 3, 'https://images.unsplash.com/photo-1627398242454-45a1465c2479?w=800', 1299.00, 45),
('Modern CSS & UI/UX Design', 'Master CSS Grid, Flexbox, animations, and responsive design. Create stunning user interfaces.', '2025-02-01 15:00:00', 'Casablanca Design Studio, Casablanca', 3, 'https://images.unsplash.com/photo-1507721999472-8ed4421c4af2?w=800', 249.00, 90),

-- AI & Machine Learning Events (category_id = 4)
('AI & Deep Learning Summit', 'Explore neural networks, computer vision, NLP, and generative AI. Featuring keynotes from Google AI researchers.', '2024-12-30 08:00:00', 'Casablanca AI Center, Casablanca', 4, 'https://images.unsplash.com/photo-1677442136019-21780ecad995?w=800', 999.00, 250),
('Machine Learning with Python', 'Hands-on workshop covering scikit-learn, TensorFlow, and PyTorch. Build predictive models from scratch.', '2025-01-12 11:00:00', 'Marrakech Data Lab, Marrakech', 4, 'https://images.unsplash.com/photo-1555255707-c07966088b7b?w=800', 699.00, 55),
('ChatGPT & LLM Applications', 'Build AI-powered applications using OpenAI APIs, LangChain, and vector databases. Real-world use cases.', '2025-01-20 14:00:00', 'Rabat Innovation Hub, Rabat', 4, 'https://images.unsplash.com/photo-1676277791608-ac5c30d8f6a8?w=800', 549.00, 100),

-- Data & Analytics Events (category_id = 5)
('Big Data Analytics Workshop', 'Process massive datasets with Apache Spark, Hadoop, and modern data pipelines. Industry case studies.', '2025-01-08 09:30:00', 'Casablanca Data Center, Casablanca', 5, 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=800', 799.00, 65),
('Power BI & Tableau Masterclass', 'Create interactive dashboards and data visualizations. Transform raw data into actionable insights.', '2025-01-18 13:00:00', 'Tanger Business School, Tanger', 5, 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=800', 449.00, 75),
('Data Science Career Fair', 'FREE networking event connecting data professionals with top Moroccan companies. Resume reviews included.', '2025-02-05 10:00:00', 'Rabat Tech Park, Rabat', 5, 'https://images.unsplash.com/photo-1591696205602-2f950c417cb9?w=800', 0.00, 300),

-- Networks & Telecom Events (category_id = 6)
('5G & Network Engineering', 'Explore next-generation networks, SDN, NFV, and 5G infrastructure. Hands-on Cisco labs.', '2025-01-22 10:00:00', 'Casablanca Telecom Institute, Casablanca', 6, 'https://images.unsplash.com/photo-1544197150-b99a580bb7a8?w=800', 599.00, 50),
('Network Security & Firewalls', 'Configure enterprise-grade firewalls, VPNs, and intrusion detection systems. Certification prep included.', '2025-02-10 09:00:00', 'Fes Network Academy, Fes', 6, 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=800', 699.00, 40),

-- Startups & Innovation Events (category_id = 7)
('Startup Pitch Competition 2025', 'Present your startup idea to investors and win up to 100,000 MAD in funding. Mentorship included.', '2025-01-30 16:00:00', 'Casablanca Startup Hub, Casablanca', 7, 'https://images.unsplash.com/photo-1559136555-9303baea8ebd?w=800', 0.00, 120),
('Tech Entrepreneurship Bootcamp', 'Learn how to launch and scale a tech startup. From MVP to market fit with successful founders.', '2025-02-15 10:00:00', 'Rabat Incubator, Rabat', 7, 'https://images.unsplash.com/photo-1556761175-b413da4baf72?w=800', 1499.00, 35),

-- Hackathons & Meetups Events (category_id = 8)
('Morocco AI Hackathon 48h', 'Build AI solutions for real-world problems. 50,000 MAD in prizes. FREE for students!', '2024-12-27 18:00:00', 'Casablanca Innovation Center, Casablanca', 8, 'https://images.unsplash.com/photo-1504384308090-c894fdcc538d?w=800', 0.00, 200),
('Monthly Developers Meetup', 'Casual networking event for developers. Lightning talks, code reviews, and pizza! All levels welcome.', '2025-01-17 19:00:00', 'Marrakech Tech Cafe, Marrakech', 8, 'https://images.unsplash.com/photo-1515187029135-18ee286d815b?w=800', 0.00, 80);

-- Insert Sample Admin User (username: admin, password: admin123)
-- Password hash for 'admin123' using PHP password_hash()
INSERT INTO users (username, password_hash) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Insert Sample Public Users
INSERT INTO users_public (email, password_hash, full_name) VALUES
('user1@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Ahmed Bennani'),
('user2@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Fatima El Amrani'),
('user3@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Youssef Alaoui');

-- Insert Sample Registrations
INSERT INTO registrations (event_id, full_name, email, ticket_code, user_id) VALUES
(1, 'Ahmed Bennani', 'user1@example.com', 'TICKET-K8S-001', 1),
(1, 'Sara Idrissi', 'sara@example.com', 'TICKET-K8S-002', NULL),
(3, 'Fatima El Amrani', 'user2@example.com', 'TICKET-DEVOPS-001', 2),
(5, 'Youssef Alaoui', 'user3@example.com', 'TICKET-CYBER-001', 3),
(10, 'Ahmed Bennani', 'user1@example.com', 'TICKET-AI-001', 1),
(20, 'Mehdi Tazi', 'mehdi@example.com', 'TICKET-MEETUP-001', NULL);

-- Insert Sample Favorites
INSERT INTO user_favorites (user_id, event_id) VALUES
(1, 1),
(1, 10),
(1, 20),
(2, 3),
(2, 5),
(3, 10),
(3, 15);
