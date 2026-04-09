# -*- coding: utf-8 -*-
import warnings
import sys
import os

# Suppress all warnings to ensure clean JSON output
warnings.filterwarnings('ignore')

# Suppress print statements to stdout except for final JSON
import logging
logging.disable(logging.CRITICAL)

import mysql.connector
import re
from collections import Counter
import json
import math
from datetime import date, datetime

class DateTimeEncoder(json.JSONEncoder):
    """Custom JSON encoder for datetime and date objects"""
    def default(self, o):
        if isinstance(o, (date, datetime)):
            return o.isoformat()
        return super().default(o)

class IndexationEngine:
    def __init__(self):
        self.db_config = {
            'host': 'localhost',
            'port': 3307,           # Changed from default 3306 to 3307
            'user': 'root',
            'password': '',  # Empty for XAMPP default
            'database': 'unicef_news_db'
        }
    
    def preprocess_text(self, text):
        """Text preprocessing: lowercase, remove punctuation, tokenize"""
        text = text.lower()
        text = re.sub(r'[^a-zA-Z\s]', '', text)
        tokens = text.split()
        stopwords = {'the', 'a', 'an', 'and', 'or', 'but', 'in', 'on', 'at', 'to', 'for', 
                    'of', 'with', 'by', 'is', 'are', 'was', 'were', 'be', 'been', 'being',
                    'has', 'have', 'had', 'that', 'this', 'these', 'those'}
        tokens = [token for token in tokens if token not in stopwords and len(token) > 2]
        return tokens
    
    def compute_tf(self, tokens):
        """Compute Term Frequency"""
        tf = Counter(tokens)
        total_terms = len(tokens)
        if total_terms > 0:
            for term in tf:
                tf[term] = tf[term] / total_terms
        return tf
    
    def compute_idf(self, all_documents_tokens):
        """Compute Inverse Document Frequency"""
        total_docs = len(all_documents_tokens)
        term_doc_count = Counter()
        
        for doc_tokens in all_documents_tokens:
            unique_terms = set(doc_tokens)
            for term in unique_terms:
                term_doc_count[term] += 1
        
        idf = {}
        for term, doc_count in term_doc_count.items():
            idf[term] = math.log(total_docs / (doc_count + 1)) + 1  # Added smoothing
        
        return idf
    
    def search_and_index(self, query):
        """Main search and indexation function"""
        try:
            connection = mysql.connector.connect(**self.db_config)
            cursor = connection.cursor(dictionary=True)
            
            # Fetch all documents
            cursor.execute("SELECT id, title, content, is_indexed FROM unicef_news")
            documents = cursor.fetchall()
            
            if not documents:
                cursor.close()
                connection.close()
                return {
                    "results": [],
                    "indexed_count": 0,
                    "query": query,
                    "total_matches": 0
                }
            
            # Preprocess all documents
            all_tokens = []
            doc_ids = []
            doc_titles = []
            
            for doc in documents:
                full_text = f"{doc['title']} {doc['content']}"
                tokens = self.preprocess_text(full_text)
                all_tokens.append(tokens)
                doc_ids.append(doc['id'])
                doc_titles.append(doc['title'])
            
            # Preprocess query
            query_tokens = self.preprocess_text(query)
            query_tf = self.compute_tf(query_tokens)
            
            # Compute IDF across all documents
            idf_scores = self.compute_idf(all_tokens)
            
            # Calculate TF-IDF for each document
            scores = []
            for idx, doc_tokens in enumerate(all_tokens):
                doc_tf = self.compute_tf(doc_tokens)
                score = 0
                
                for term in query_tokens:
                    if term in doc_tf and term in idf_scores:
                        tfidf_term = doc_tf[term] * idf_scores[term]
                        score += tfidf_term * query_tf.get(term, 0)
                
                if score > 0:
                    scores.append((doc_ids[idx], score, doc_titles[idx]))
            
            # Sort by score
            scores.sort(key=lambda x: x[1], reverse=True)
            
            # Update is_indexed flag for relevant documents
            indexed_count = 0
            for doc_id, score, title in scores[:10]:  # Index top 10 most relevant
                cursor.execute("""
                    UPDATE unicef_news 
                    SET is_indexed = TRUE, indexed_date = NOW() 
                    WHERE id = %s AND is_indexed = FALSE
                """, (doc_id,))
                if cursor.rowcount > 0:
                    indexed_count += 1
            
            # Log the search query
            matched_docs_json = json.dumps([doc_id for doc_id, _, _ in scores[:10]])
            cursor.execute("""
                INSERT INTO indexation_log (query_text, matched_docs, indexed_count)
                VALUES (%s, %s, %s)
            """, (query, matched_docs_json, indexed_count))
            
            connection.commit()
            
            # Fetch full details of relevant documents
            if scores:
                doc_ids_list = [doc_id for doc_id, _, _ in scores[:10]]
                format_strings = ','.join(['%s'] * len(doc_ids_list))
                # Pass doc_ids_list twice: once for WHERE IN clause and once for ORDER BY FIELD clause
                cursor.execute(f"""
                    SELECT * FROM unicef_news 
                    WHERE id IN ({format_strings})
                    ORDER BY FIELD(id, {format_strings})
                """, doc_ids_list + doc_ids_list)
                results = cursor.fetchall()
            else:
                results = []
            
            cursor.close()
            connection.close()
            
            return {
                "results": results,
                "indexed_count": indexed_count,
                "query": query,
                "total_matches": len(scores)
            }
        except mysql.connector.Error as db_err:
            raise Exception(f"Database error: {str(db_err)}")
        except Exception as e:
            raise Exception(f"Search error: {str(e)}")

if __name__ == "__main__":
    # Handle help flags
    if len(sys.argv) > 1 and sys.argv[1] in ['--help', '-h', '--version', '-v']:
        print("UNICEF News Indexation Engine")
        print("Usage: python indexation_engine.py <search_query>")
        print("Example: python indexation_engine.py 'children vaccination'")
        sys.exit(0)
    
    if len(sys.argv) > 1:
        try:
            query = sys.argv[1]
            engine = IndexationEngine()
            result = engine.search_and_index(query)
            print(json.dumps(result, cls=DateTimeEncoder))
        except mysql.connector.Error as db_error:
            # Database error
            print(json.dumps({
                "error": f"Database error: {str(db_error)}",
                "results": [],
                "indexed_count": 0,
                "total_matches": 0
            }))
            sys.exit(1)
        except Exception as e:
            # General error
            print(json.dumps({
                "error": f"Error: {str(e)}",
                "results": [],
                "indexed_count": 0,
                "total_matches": 0
            }))
            sys.exit(1)
    else:
        print(json.dumps({"error": "No query provided", "results": [], "indexed_count": 0, "total_matches": 0}))