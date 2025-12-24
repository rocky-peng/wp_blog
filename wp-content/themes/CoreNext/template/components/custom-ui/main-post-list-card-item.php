<div class="c-main-post-list-item c-main-post-list-card-item">
    <div class="thumbnail-warp">
        <a href="{url}" target="_blank" class="thumbnail-a">
            <img class="thumbnail" src="{thumbnail}" alt="{title}">
        </a>
    </div>
    <div class="c-item-meta-warp">
        <h2><a href="{url}" target="_blank" class="c-item-title">
                <span class="item-sticky" hide="{hide_sticky}">置顶</span>{title}
                <span hide="{hide_sub_title}" class="c-item-sub-title">
                        <span hide="{hide_title_default}">[{sub_title}]</span>
                        <span hide="{hide_title_color}" style="color:{sub_title_color}">[{sub_title}]</span>
                    </span>
            </a>
        </h2>
        <div class="c-item-meta">
            <div class="meta-top">
                <div class="cate-warp">
                    <a href="{cate_url}" target="_blank">#{cate_name}</a>
                </div>
                <div class="c-meta-right">
                    <span hide="{hide_views}"><i class="el-icon-view"></i> {views}</span>
                    <span><i class="el-icon-chat-square"></i> {comment_number}</span>
                    <span><i class="czs-heart-l"></i> {post_like}</span>
                </div>
            </div>
            <div class="c-meta-left">
                <span class="c-item-author">
                    <img class="author-avatar" src="{author_avatar}" alt="{author_name}">
                    {author_name}</span>
                <span class="c-item-date">{date}</span>
            </div>
        </div>
    </div>
</div>