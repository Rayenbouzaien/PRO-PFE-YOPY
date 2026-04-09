# -*- coding: utf-8 -*-
import requests
from bs4 import BeautifulSoup
import mysql.connector
from datetime import datetime
import time
import sys

class UNICEFNewsExtractor:
    def __init__(self):
        self.db_config = {
            'host': 'localhost',
            'port': 3307,           # Changed from default 3306 to 3307
            'user': 'root',
            'password': '',  # Empty for XAMPP default
            'database': 'unicef_news_db'
        }
        
    def extract_news(self, num_posts=20):
        """Extract news from UNICEF website using web scraping"""
        news_list = []
        
        # Try to scrape from UNICEF news page
        try:
            print("🌐 Fetching UNICEF news from web...")
            news_list = self.scrape_unicef_news()
        except Exception as e:
            print(f"⚠️ Web scraping failed: {e}")
            print("📝 Using sample news data instead...")
            # Fallback to sample data
            news_list = self.get_sample_news()
        
        return news_list[:num_posts]
    
    def scrape_unicef_news(self):
        """Fetch news articles from UNICEF RSS feeds (more reliable than scraping)"""
        news_list = []
        import xml.etree.ElementTree as ET
        
        try:
            # UNICEF RSS feeds
            rss_feeds = [
                'https://www.unicef.org/feed.xml',  # Main news feed
                'https://www.unicef.org/news/feed.xml',  # News feed
            ]
            
            headers = {
                'User-Agent': 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
            }
            
            for feed_url in rss_feeds:
                try:
                    print(f"   Fetching RSS from {feed_url}...")
                    response = requests.get(feed_url, headers=headers, timeout=10)
                    response.raise_for_status()
                    
                    # Parse XML
                    root = ET.fromstring(response.content)
                    
                    # Extract items from RSS
                    for item in root.findall('.//item'):
                        try:
                            title_elem = item.find('title')
                            description_elem = item.find('description')
                            link_elem = item.find('link')
                            pubDate_elem = item.find('pubDate')
                            
                            if title_elem is None or description_elem is None:
                                continue
                            
                            title = title_elem.text or ''
                            content = description_elem.text or title
                            url = link_elem.text if link_elem is not None else feed_url
                            publish_date = pubDate_elem.text if pubDate_elem is not None else datetime.now().strftime('%Y-%m-%d')
                            
                            # Clean HTML tags from content if present
                            from html import unescape
                            content = unescape(content)
                            soup = BeautifulSoup(content, 'html.parser')
                            content = soup.get_text(strip=True)
                            
                            # Parse date
                            try:
                                # Try RFC 2822 format (common in RSS)
                                from email.utils import parsedate_to_datetime
                                dt = parsedate_to_datetime(publish_date)
                                publish_date = dt.strftime('%Y-%m-%d')
                            except:
                                try:
                                    # Try ISO format
                                    publish_date = publish_date[:10] if len(publish_date) >= 10 else datetime.now().strftime('%Y-%m-%d')
                                except:
                                    publish_date = datetime.now().strftime('%Y-%m-%d')
                            
                            if title and content and len(content) > 20:
                                news_list.append({
                                    'title': title[:200],
                                    'content': content[:1000],
                                    'url': url,
                                    'publish_date': publish_date
                                })
                                
                                if len(news_list) >= 50:
                                    print(f"   ✅ Fetched {len(news_list)} articles from RSS")
                                    return news_list
                        
                        except Exception as e:
                            continue
                    
                except requests.RequestException as e:
                    print(f"   ⚠️ Failed to fetch RSS feed {feed_url}: Network error")
                    continue
                except Exception as e:
                    print(f"   ⚠️ Failed to parse RSS feed: {str(e)[:50]}")
                    continue
            
            if news_list:
                print(f"   ✅ Fetched {len(news_list)} articles from RSS feeds")
                return news_list
            else:
                raise Exception("No articles found in RSS feeds")
                
        except Exception as e:
            print(f"   ❌ RSS fetching error: {str(e)[:100]}")
            raise
    
    def get_sample_news(self):
        """Sample UNICEF news data for demonstration"""
        return [
            {
                'title': 'UNICEF launches emergency response for children affected by conflict',
                'content': 'UNICEF is scaling up its emergency response to protect children in conflict zones. The organization is providing essential supplies including water, nutrition, and education materials to affected families. More than 10 million children need urgent humanitarian assistance.',
                'url': 'https://www.unicef.org/press-releases/emergency-response',
                'publish_date': '2024-01-15'
            },
            {
                'title': 'Global vaccination campaign reaches millions of children',
                'content': 'A historic global vaccination campaign has successfully vaccinated millions of children against preventable diseases. UNICEF and WHO partnered to deliver vaccines to remote areas. Measles, polio, and diphtheria vaccinations were prioritized.',
                'url': 'https://www.unicef.org/press-releases/vaccination-campaign',
                'publish_date': '2024-01-10'
            },
            {
                'title': 'Climate change impacts on child education in vulnerable regions',
                'content': 'Climate-related disasters are disrupting education for millions of children worldwide, UNICEF reports. Floods, droughts, and extreme weather events have destroyed schools and displaced families. Urgent action needed to protect children education.',
                'url': 'https://www.unicef.org/stories/climate-education',
                'publish_date': '2024-01-05'
            },
            {
                'title': 'Child malnutrition crisis deepens in conflict zones',
                'content': 'Severe acute malnutrition rates have doubled in conflict-affected regions. UNICEF is scaling up nutrition programs and therapeutic feeding centers. Immediate funding required to save children lives.',
                'url': 'https://www.unicef.org/press-releases/malnutrition-crisis',
                'publish_date': '2024-01-03'
            },
            {
                'title': 'Digital learning initiative reaches underserved communities',
                'content': 'UNICEF launches innovative digital learning platform for children without internet access. Offline content and solar-powered devices are being distributed. The program aims to reach 50 million children by 2025.',
                'url': 'https://www.unicef.org/stories/digital-learning',
                'publish_date': '2024-01-01'
            },
            {
                'title': 'Water and sanitation program benefits 2 million children',
                'content': 'UNICEF completed major water sanitation infrastructure project serving rural communities. New wells and latrines reduce waterborne diseases. Child mortality rates in targeted areas decreased by 40%.',
                'url': 'https://www.unicef.org/stories/water-sanitation',
                'publish_date': '2023-12-28'
            },
            {
                'title': 'Maternal and child health services expanded in Africa',
                'content': 'UNICEF opens 500 new health clinics across sub-Saharan Africa. Services include prenatal care, childbirth assistance, and postnatal counseling. Expected to serve 5 million mothers and children annually.',
                'url': 'https://www.unicef.org/press-releases/maternal-health',
                'publish_date': '2023-12-25'
            },
            {
                'title': 'Child protection officers deployed in crisis countries',
                'content': 'UNICEF deploys 1,000 child protection specialists to conflict-affected regions. Officers work to identify at-risk children and provide psychosocial support. Focus on preventing child exploitation and trafficking.',
                'url': 'https://www.unicef.org/press-releases/child-protection',
                'publish_date': '2023-12-22'
            },
            {
                'title': 'Early childhood development programs show remarkable results',
                'content': 'New UNICEF early childhood development initiative in 20 countries demonstrates improved school readiness. Children receiving services scored 35% higher in cognitive assessments. Program expanding to additional nations.',
                'url': 'https://www.unicef.org/stories/early-childhood',
                'publish_date': '2023-12-20'
            },
            {
                'title': 'Girls education scholarships empower next generation leaders',
                'content': 'Over 100,000 girls receive education scholarships through UNICEF program. Scholarships cover tuition, materials, and school meals. 95% graduation rate among scholarship recipients.',
                'url': 'https://www.unicef.org/stories/girls-education',
                'publish_date': '2023-12-18'
            },
            {
                'title': 'Refugee children receive support with new learning centers',
                'content': 'UNICEF establishes learning centers in refugee camps providing basic education to 250,000 displaced children. Centers offer vocational training and psychosocial counseling alongside academics.',
                'url': 'https://www.unicef.org/press-releases/refugee-education',
                'publish_date': '2023-12-15'
            },
            {
                'title': 'Child labor initiatives show 60% decrease in target regions',
                'content': 'UNICEF anti-child labor program succeeds in reducing child labor by 60% in pilot countries. Community awareness campaigns and school enrollment drives are primary success factors. Expansion planned for 2024.',
                'url': 'https://www.unicef.org/stories/child-labor',
                'publish_date': '2023-12-12'
            },
            {
                'title': 'Mental health services reach adolescents in emerging economies',
                'content': 'UNICEF launches mental health support programs targeting 15-19 year olds. Services address anxiety, depression, and trauma through trained counselors. Already benefiting 500,000 adolescents.',
                'url': 'https://www.unicef.org/stories/mental-health',
                'publish_date': '2023-12-10'
            },
            {
                'title': 'Emergency nutrition assistance prevents famine in drought zones',
                'content': 'UNICEF delivers fortified nutrition packages to 8 million children facing famine conditions. Mobile clinics provide treatment for severe acute malnutrition. Mortality rates prevented through rapid response.',
                'url': 'https://www.unicef.org/press-releases/emergency-nutrition',
                'publish_date': '2023-12-08'
            },
            {
                'title': 'Innovation lab develops solar-powered medical equipment for remote clinics',
                'content': 'UNICEF innovation team creates off-grid solar medical solutions for remote areas. Solar refrigeration units preserve vaccines and medications. Technology deployed in 15 African countries.',
                'url': 'https://www.unicef.org/stories/solar-innovation',
                'publish_date': '2023-12-05'
            },
            {
                'title': 'Disability inclusion programs ensure equal opportunity for children',
                'content': 'UNICEF expands disability inclusion initiatives in mainstream schools. 200,000 children with disabilities now integrated into regular education systems. Assistive devices and accessibility improvements implemented.',
                'url': 'https://www.unicef.org/stories/disability-inclusion',
                'publish_date': '2023-12-02'
            },
            {
                'title': 'Immunization week reaches remote mountain communities',
                'content': 'UNICEF health teams trek to remote mountain villages delivering vaccines against DPT, polio, and hepatitis. Over 1 million children vaccinated despite challenging terrain and weather conditions.',
                'url': 'https://www.unicef.org/press-releases/immunization-week',
                'publish_date': '2023-11-29'
            },
            {
                'title': 'School feeding programs combat hunger and boost attendance',
                'content': 'UNICEF school meals initiative now feeds 50 million children daily across developing nations. Attendance rates increased by 35% and academic performance improved. Nutrition-linked to cognitive development.',
                'url': 'https://www.unicef.org/stories/school-feeding',
                'publish_date': '2023-11-26'
            },
            {
                'title': 'Birth registration campaign ensures children have legal identity',
                'content': 'UNICEF birth registration drive registers 15 million children for legal citizenship. Mobile registration units visit remote villages. Legal identification opens access to education, healthcare, and justice systems.',
                'url': 'https://www.unicef.org/press-releases/birth-registration',
                'publish_date': '2023-11-23'
            },
            {
                'title': 'WASH programs eliminate open defecation in multiple municipalities',
                'content': 'UNICEF water, sanitation, hygiene project achieves open-defecation-free status in 50 municipalities. Infrastructure improvements combined with behavior change campaigns. Health outcomes drastically improved.',
                'url': 'https://www.unicef.org/stories/wash-programs',
                'publish_date': '2023-11-20'
            },
            {
                'title': 'Youth employment skills training program graduates thousands',
                'content': 'UNICEF vocational training initiative graduates 100,000 youth with employable skills. Courses cover technology, hospitality, and trades. 70% employment rate achieved within 6 months post-training.',
                'url': 'https://www.unicef.org/stories/youth-employment',
                'publish_date': '2023-11-17'
            },
            {
                'title': 'Child-friendly judicial systems protect vulnerable young offenders',
                'content': 'UNICEF works with governments to implement child-friendly courts in 30 countries. Rehabilitation rather than punishment emphasized. Reoffending rates dropped significantly in participating nations.',
                'url': 'https://www.unicef.org/press-releases/child-justice',
                'publish_date': '2023-11-14'
            },
            {
                'title': 'Micronutrient fortification reduces anemia in school children',
                'content': 'UNICEF fortified food program delivers iron and vitamin-enriched meals to schools. Anemia prevalence among children dropped from 45% to 25% in target areas. Program expanding region-wide.',
                'url': 'https://www.unicef.org/stories/micronutrient-fortification',
                'publish_date': '2023-11-11'
            },
            {
                'title': 'Emergency response mobilizes aid for sudden natural disasters',
                'content': 'UNICEF rapid response team deploys within 72 hours of earthquake disaster. Water trucks, medical supplies, and shelter distributed to 500,000 affected people. Child protection teams identify separated children.',
                'url': 'https://www.unicef.org/press-releases/emergency-disaster',
                'publish_date': '2023-11-08'
            },
            {
                'title': 'Early marriage prevention initiatives protect girls in developing countries',
                'content': 'UNICEF-led programs reduce child marriage rates by 50% in pilot regions through education and community engagement. Legal reform and enforcement emphasized. Girls continue education instead of becoming child brides.',
                'url': 'https://www.unicef.org/stories/early-marriage-prevention',
                'publish_date': '2023-11-05'
            },
            {
                'title': 'Breastfeeding promotion increases infant survival rates',
                'content': 'UNICEF global breastfeeding initiative promotes exclusive breastfeeding for first 6 months. Infant mortality reduced by 30% in participating communities. Mother-to-child health transmission rates decreased.',
                'url': 'https://www.unicef.org/press-releases/breastfeeding',
                'publish_date': '2023-11-02'
            },
            {
                'title': 'Renewable energy powers health clinics in rural areas',
                'content': 'UNICEF solar and wind power project brings electricity to 200 rural health clinics. Enables refrigeration for vaccines and laboratory testing capabilities. Healthcare quality dramatically improved.',
                'url': 'https://www.unicef.org/stories/renewable-energy-health',
                'publish_date': '2023-10-30'
            },
            {
                'title': 'Children express voices through youth councils and advocacy',
                'content': 'UNICEF establishes youth councils in 100 cities allowing children to advocate for change. Young people participate in policy decisions affecting their lives. 5,000 children involved in advocacy efforts.',
                'url': 'https://www.unicef.org/stories/youth-advocacy',
                'publish_date': '2023-10-27'
            },
            {
                'title': 'Genetic disease screening program prevents inherited disorders',
                'content': 'UNICEF newborn screening initiative identifies genetic disorders in 2 million newborns. Early intervention prevents severe disabilities and deaths. Counseling supports families through treatment.',
                'url': 'https://www.unicef.org/press-releases/genetic-screening',
                'publish_date': '2023-10-24'
            },
        ]
    
    def save_to_database(self, news_items):
        """Save extracted news to MySQL database"""
        connection = None
        cursor = None
        
        try:
            connection = mysql.connector.connect(**self.db_config)
            cursor = connection.cursor()
            
            saved_count = 0
            for news in news_items:
                # Check if news already exists
                check_query = "SELECT id FROM unicef_news WHERE title = %s"
                cursor.execute(check_query, (news['title'],))
                existing = cursor.fetchone()
                
                if not existing:
                    query = """
                        INSERT INTO unicef_news (title, content, url, publish_date, is_indexed)
                        VALUES (%s, %s, %s, %s, %s)
                    """
                    cursor.execute(query, (
                        news['title'], 
                        news['content'], 
                        news['url'], 
                        news['publish_date'],
                        False
                    ))
                    saved_count += 1
            
            connection.commit()
            print(f"✅ Saved {saved_count} new news items to database")
            
        except mysql.connector.Error as err:
            print(f"❌ Database Connection Error: {err}")
            print("\n⚠️ TROUBLESHOOTING:")
            print("   1. Ensure MySQL is running in XAMPP Control Panel")
            print("   2. Verify database 'unicef_news_db' exists")
            print("   3. Check credentials in config/config.php:")
            print("      - DB_HOST = 'localhost'")
            print("      - DB_USER = 'root'")
            print("      - DB_PASS = '' (empty)")
            print("      - DB_NAME = 'unicef_news_db'")
            print("   4. Test in phpMyAdmin: http://localhost/phpmyadmin")
            
        finally:
            if connection is not None and connection.is_connected():
                if cursor is not None:
                    cursor.close()
                connection.close()

if __name__ == "__main__":
    extractor = UNICEFNewsExtractor()
    print("🔍 Extracting UNICEF news...")
    num_posts = int(sys.argv[1]) if len(sys.argv) > 1 else 20
    news = extractor.extract_news(num_posts=num_posts)
    print(f"📰 Extracted {len(news)} news items")
    extractor.save_to_database(news)