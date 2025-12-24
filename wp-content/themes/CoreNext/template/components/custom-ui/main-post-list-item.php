<div class="c-main-post-list-item">
    <div class="c-item-left">
        <a href="{url}" target="_blank">
            <img class="thumbnail" src="{thumbnail}" alt="{title}">
        </a>
        <div class="cat-float"><a href="{cate_url}" target="{target}">{cate_name}</a></div>
    </div>
    <div class="c-item-right">
        <div class="post-new" hide="{hide_new}">new</div>
        <div>
            <h2><a href="{url}" target="_blank" class="c-item-title">
                    <span class="item-sticky" hide="{hide_sticky}">置顶</span>{title}
                    <span hide="{hide_sub_title}" class="c-item-sub-title">
                        <span hide="{hide_title_default}">[{sub_title}]</span>
                        <span hide="{hide_title_color}" style="color:{sub_title_color}">[{sub_title}]</span>
                    </span>
                </a>
            </h2>
            <div class="c-item-excerpt">
                {post_excerpt}
            </div>
        </div>
        <div class="c-item-meta">
            <div class="c-meta-left">
                <span class="c-item-author">
                    <img class="author-avatar" src="{author_avatar}"  alt="{author_name}">
                    {author_name}</span>
                <span class="c-item-date">{date}</span>
            </div>
            <div class="c-meta-right">
                <span hide="{hide_views}"><i class="el-icon-view"></i> {views}</span>
                <span><i class="el-icon-chat-square"></i> {comment_number}</span>
                <span><i class="czs-heart-l"></i> {post_like}</span>
            </div>
        </div>

    </div>
</div>