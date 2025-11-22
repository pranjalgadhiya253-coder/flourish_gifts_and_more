@extends('users.layout.master')
@section('content')
@if(isset($comments) && $comments->isNotEmpty())
    <div id="comments-section">
        <div class="comments-section-frame">
        @foreach($comments as $comment)
            <div class="comment">
                <div class="comments-user-icon">
                    <i class="fa-regular fa-comment"></i>
                </div>
                <div class="comment-box">
                    <div class="comments-user-time">
                        <p class="comments-users"><strong>{{ $comment->username }}</strong></p>
                        <p class="comment-times">{{ \Carbon\Carbon::parse($comment->created_at)->diffForHumans() }}</p class="">
                    </div>
                    <p class="user-comments-section">{{ $comment->comments }}</p>
                </div>
            </div>
        @endforeach
        </div>
    </div>
@else
    <p>No comments available for this product.</p>
@endif
@endsection