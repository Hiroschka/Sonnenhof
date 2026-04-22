import React from 'react';
import Layout from '../../components/Layout';
import Link from 'next/link';
import { blogPosts } from '../../lib/demo-data';
import styles from '../../styles/blog.module.css';

export default function BlogPage() {
  const posts = blogPosts;

  return (
    <Layout>
      <div className={styles.blogContainer}>
        <div className="container">
          <h1>Blog</h1>
          <p>Aktuelle Artikel und Tipps zur Reittherapie</p>

          {posts.length === 0 ? (
            <p className={styles.noPosts}>Keine Blog-Artikel verfügbar.</p>
          ) : (
            <div className={styles.postsList}>
              {posts.map((post) => (
                <article key={post._id} className={styles.postCard}>
                  <h2>{post.title}</h2>
                  <p className={styles.postMeta}>
                    {new Date(post.createdAt).toLocaleDateString('de-DE')}
                    {post.category && ` · ${post.category}`}
                  </p>
                  <p className={styles.excerpt}>
                    {post.excerpt || post.content.substring(0, 150)}...
                  </p>
                  <Link href={`/blog/${post.slug}`} className={styles.readMore}>
                    Mehr lesen →
                  </Link>
                </article>
              ))}
            </div>
          )}
        </div>
      </div>
    </Layout>
  );
}
