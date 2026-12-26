import React, { useState, useEffect } from 'react';
import Comment from './Comment';

function CommentItem(props) {
	let { comment } = props;
	const [showBox, setShowBox] = useState(false);
	const [content, setContent] = useState('');
	const [comments, setComments] = useState([]);
	const [total, setTotal] = useState(0);
	const [page, setPage] = useState(1);
	const [perPage, setPerPage] = useState(10);
	const [showMore, setShowMore] = useState(true)

	useEffect(() => {
		setComments(comment.childrens)
	},[comment])

	const viewMoreReply = () => {
		axios.get(`/v1/comments/childrens?object_id=${comment.id}&page=${page+1}`)
		.then((response) => {
			setComments((prevComments) => [...prevComments, ...response.data.comments.data])
			setPage(response.data.comments.current_page)
			setTotal(response.data.comments.total)			
			setShowMore(response.data.comments.next_page_url ? true : false)
			
		})
	}

	let newProps = {...props}
	delete newProps['comment']
	let parentcomment = {
		id: comment.id,
		name: comment.user.name,
	}
	let commentHtml = comments.map((c, i) => {
		return <Comment parentcomment={parentcomment} comment={c} {...newProps} key={i} />
	})

	return (
			<div className="comment-item" id={"comment-item-"+comment.id}>
				<Comment  {...props} />				
				<div className="reply-container mb-3">						
					{commentHtml}
					{comment.childrens_count > 3 && showMore &&
						<span className="text-small cursor" onClick={() => viewMoreReply()}>Xem thêm trả lời</span>
					}
				</div>
			</div>			
	);

}

export default CommentItem;