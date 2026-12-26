import React, { useState, useEffect } from 'react';
import Pageginator from '../../widgets/Pageginator';
import CommentItem from './CommentItem';
function CommentList(props){

	let {object_id, object, user} = props;

	const [comments, setComments] = useState([])
	const [total, setTotal] = useState(0);
	const [page, setPage] = useState(1);
	const [perPage, setPerPage] = useState(10);

	useEffect(() => {
		fetchComment(1)
	}, [])

	const fetchComment = (page) => {
		axios.get(`/v1/comments?object=${object}&object_id=${object_id}&page=${page}`)
		.then((response) => {
			setComments(response.data.comments.data)
			setPage(response.data.comments.current_page)
			setTotal(response.data.comments.total)
		})
	}

	const clickPage = (page) => {
		fetchComment(page)
	}

	let size = total / perPage;
	let size_r = total % perPage;
	size = size + (size_r > 0 ? 1 : 0)
	size = parseInt(size);

	return(
		<div className="mt-3">
			{
				comments.map((comment, index) => {
					return <CommentItem key={index} comment={comment} {...props} />
				})
			}
			{ size > 1 ?
				<div className="paginate-container">
				    <nav>
						<Pageginator total={size} 
							 current_page={page} 
							 per_page={perPage}
							 updateOnMount={true}
							 onClickPage={(i) => clickPage(i)}/>
						
					</nav>
				</div>
				: ""
			}
		</div>
	)
}

export default CommentList;