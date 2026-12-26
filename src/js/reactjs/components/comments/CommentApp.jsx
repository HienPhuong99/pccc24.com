import React, { useState, useEffect } from 'react';
import { render } from 'react-dom';
import CommentList from './CommentList';
import CommentForm from './CommentForm';
function CommentApp(props){
	
	return(
		<React.Fragment>
			<CommentForm {...props} />
			<CommentList {...props} />		        
		</React.Fragment>
	);
}

$( document ).ready(function(){	
	const commentBoxContainer = document.querySelector('#comment-box');
	if (commentBoxContainer){
		let props = JSON.parse(commentBoxContainer.dataset.props);
		render(<CommentApp {...props}/>, commentBoxContainer);
	}
});
