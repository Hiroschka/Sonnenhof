import React from 'react';
import Layout from '../../components/Layout';
import { blogPosts, getBlogPostBySlug } from '../../lib/demo-data';
import styles from '../../styles/blog-post.module.css';

export default function BlogPost({ post }) {
  if (!post) return <Layout><div className={styles.notFound}>Post not found</div></Layout>;

  return (
    <Layout>
      <article className={styles.blogPost}>
        <div className="container">
          <header className={styles.header}>
            <h1>{post.title}</h1>
            <p className={styles.meta}>
              {new Date(post.createdAt).toLocaleDateString('de-DE')}
              {post.category && ` · ${post.category}`}
            </p>
          </header>

          <div className={styles.content}>
            {post.content}
          </div>

          <footer className={styles.footer}>
            <p>Written on {new Date(post.createdAt).toLocaleDateString('de-DE')}</p>
          </footer>
        </div>
      </article>
    </Layout>
  );
}

export async function getStaticPaths() {
  return {
    paths: blogPosts.map((post) => ({ params: { slug: post.slug } })),
    fallback: false,
  };
}

export async function getStaticProps({ params }) {
  return {
    props: {
      post: getBlogPostBySlug(params.slug),
    },
  };
}
