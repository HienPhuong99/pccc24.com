
import React, { useState, useEffect } from 'react';

function AvatarUser(props) {
	let {user} = props;

	const image_path = (path) => {
		return `/uploads/users/thumbs/${path}`
	}

	return (
			<div className="mr-2 avatar-comment">
				<a href={"/user/comments/"+user.id}>
				{user.avatar ?
					<img src={image_path(user.avatar)} alt={user.name} />
					:
					<span className="name">{user.name.charAt(0)}</span>
				}
				</a>
			</div>
	)
}

export default AvatarUser;