<?php
declare(strict_types=1);
namespace Pslms\Activities\Domain;
/** BigBlueButton API: checksum SHA1 de chamada + query + segredo. */
final class BigBlueButtonSigner {
    /** @param array<string,string> $params */
    public function signedUrl(string $serverUrl,string $call,array $params,string $sharedSecret): string {
        $query=http_build_query($params,'','&',PHP_QUERY_RFC3986);
        $checksum=sha1($call.$query.$sharedSecret);
        return rtrim($serverUrl,'/').'/bigbluebutton/api/'.$call.'?'.$query.'&checksum='.$checksum;
    }
    public function createMeetingUrl(Activity $activity): string {
        $content=$activity->content;
        return $this->signedUrl((string)$content['server_url'],'create',[
            'name'=>$activity->title,
            'meetingID'=>(string)$content['meeting_id'],
            'attendeePW'=>(string)($content['attendee_password']??'attendee'),
            'moderatorPW'=>(string)($content['moderator_password']??'moderator'),
            'record'=>!empty($content['record'])?'true':'false',
        ],(string)$content['shared_secret']);
    }
    public function joinUrl(Activity $activity,string $fullName,bool $moderator): string {
        $content=$activity->content;
        return $this->signedUrl((string)$content['server_url'],'join',[
            'meetingID'=>(string)$content['meeting_id'],
            'fullName'=>$fullName,
            'password'=>$moderator?(string)($content['moderator_password']??'moderator'):(string)($content['attendee_password']??'attendee'),
        ],(string)$content['shared_secret']);
    }
    public function recordingsUrl(Activity $activity): string {
        $content=$activity->content;
        return $this->signedUrl((string)$content['server_url'],'getRecordings',[
            'meetingID'=>(string)$content['meeting_id'],
        ],(string)$content['shared_secret']);
    }
}
