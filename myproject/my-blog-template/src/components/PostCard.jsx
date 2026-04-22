function PostCard({ post }) {
  const featuredImage = post._embedded?.['wp:featuredmedia']?.[0]?.source_url

  return (
    <article className="post-card">
      {featuredImage && (
        <div className="post-card-image">
          <img src={featuredImage} alt={post.title.rendered} />
        </div>
      )}
      <div className="post-card-content">
        <h2 dangerouslySetInnerHTML={{ __html: post.title.rendered }} />
      </div>
    </article>
  )
}

export default PostCard