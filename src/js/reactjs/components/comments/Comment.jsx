
import React, { useState, useEffect } from 'react';

import CommentForm from './CommentForm';
import AvatarUser from './AvatarUser';
function Comment(props) {
	let {comment, parentcomment} = props;

	const [showForm, setShowForm] = useState(false)
	const [likeCount,setLikeCount] = useState(0)
	const [liked, setLiked] = useState(false)

	useEffect(() => {
		setLikeCount(comment.likes_count)
		if(comment.likes.length > 0){
			setLiked(true)
		}
	},[])

	let newComment = {
		id: comment.id,
		name: comment.user.name,
	}

	const likeComment = () => {
		var params = {				
				object: "Comment",
				object_id: comment.id,
			}
		axios.post('/v1/likes', params)
			.then((response) => {				
				var count = response.data.count;
				var status = response.data.status;	
				setLikeCount(count);
				setLiked(status == 1)
			})
			.catch((error) => {
				if(error.response.status == 433){
					$("#modal-login").modal('show');
				}
				else{
					let conf = {            
				        title: "Thông báo",
				        body: "Đã xảy ra lỗi, vui lòng thử lại sau",
				    };
				    CustomAlert(conf);	
				}				
			})
	}

	let newProps = {...props}
	delete newProps['comment']

	newProps = {...newProps, ...{comment: newComment}}

	

	const userReply = () => {
		if(comment.user_reply){
			return <span className="mr-2"><i>@{comment.user_reply}:</i></span>
		}
		else{
			return ""
		}
	}


	return (
			<div className="mb-5 display-flex">
				<div className="avatar-comment-box">
					<AvatarUser user={comment.user} />
				</div>
				<div className="content-comment-box">
					<div className="mb-2 text-medium text-gray line-24">
						<a href={"/user/comments/"+comment.user.id}><b className="mr-2 text-black">{comment.user.name}</b></a>
						{userReply()}
						<span className="" dangerouslySetInnerHTML={{__html: comment.content}}>
							
						</span>		
					</div>
					<div className="display-flex flex-center text-small text-gray text-100">
						<div className="display-flex flex-center mr-3">
							<span className="mr-2 like-count">{likeCount}</span>
							<i onClick={() => likeComment()} className={liked ? "liked cursor fa fa-thumbs-o-up mr-2" : "cursor fa fa-thumbs-o-up mr-2"}></i>
						</div>												
						<div className="mr-3">
							{formatDate(comment.created_at)}
						</div>						
						<span className="cursor" onClick={() => setShowForm(true)} >
							Trả lời
						</span>	
					</div>
					{showForm &&
						<CommentForm {...newProps} closeForm={() => setShowForm(false)}/>
					}
				</div>
			</div>
	)
}

export default Comment;