import React, { useState, useEffect } from 'react';

function CommentForm(props){

	let { user, object, object_id, comment, parentcomment, closeForm } = props;

	const [content, setContent] = useState('');
	const [fullname, setFullname] = useState(user ? user.name : '');
	const [email, setEmail] = useState(user ? user.email : '');
	const [contentError, setContentError] = useState(false);
	const [fullnameError, setFullnameError] = useState(false);
	const [emailError, setEmailError] = useState(false);

	const [showButton, setShowButton] = useState(false);

	const checkUser = () => {
		if(user == null){
			$("#modal-login").modal('show');
		}
		else{
			setShowButton(true)
		}		
	}

	const saveComment = (e) => {
		if(content == ""){
			setContentError(true)
			return;
		}
		else{
			setContentError(false)		
			let parent_id, reply_user;
			if(parentcomment){				
				parent_id = parentcomment.id;
				reply_user = comment.name;
			}

			else if(comment){				
				parent_id = comment.id;
			}

			var params = {				
				content: content,
				object: object,
				object_id: object_id,
				parent_id: parent_id,
				user_reply: reply_user
			}
			axios.post('/v1/comments', params)
			.then((response) => {
				setContent('')
				let conf = {            
			        title: "Thông báo",
			        body: response.data.message,
			      };

			    CustomAlert(conf);		
			})
		}
	}

	return(
		<div>
			<div className="mt-2 comment-form">
				<textarea aria-label="Content" 
						  value={content}
						  className={contentError ? "border-red" : ""}
						  onClick={() => checkUser()}
						  onChange={(e) => setContent(e.target.value)} 
						  placeholder="Ý kiến của bạn">
				</textarea>
				
				{ showButton &&
					<div className="mt-2">
						<div className="comment-form-action">							
							<span className="btn btn-success" 
							  onClick={(e) => saveComment(e)}>Gửi</span>
							{closeForm &&
							 <span className="btn btn-danger ml-2" 
							  onClick={() => closeForm()}>Hủy</span>
							}
						</div>							
					</div>
				}		
			</div>
		</div>
	)
}

export default CommentForm;